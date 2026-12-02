<?php
namespace Digital\Deliveryzones\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\App\RequestInterface;

class SetDeliveryZone implements ObserverInterface
{
    protected $resource;

    protected $request;

    public function __construct(
        ResourceConnection $resource,
        RequestInterface $request
    ) {
        $this->resource = $resource;
        $this->request  = $request;
    }

    public function execute(Observer $observer)
    {
        $order = $observer->getEvent()->getOrder();

        if (!$order) {
            return;
        }

        $address = $order->getShippingAddress();

        $shippingMethod = $order->getShippingMethod();
        $shippingDescription = $order->getShippingDescription();

        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/CheckPlacedOrders.log');
        $logger = new \Zend_Log();
        $logger->addWriter($writer);
        $logger->info('=============================');
        $logger->info('SALES_ORDER_AFTER triggered');
        $logger->info('Increment ID: ' . $order->getIncrementId());
        $logger->info('Quote ID: ' . $order->getQuoteId());
        $logger->info('Customer ID: ' . ($order->getCustomerId() ?: 'Guest'));
        $logger->info('Is Guest: ' . ($order->getCustomerIsGuest() ? 'Yes' : 'No'));
        $logger->info('Order State: ' . $order->getState());
        $logger->info('Order Status: ' . $order->getStatus());
        $logger->info('Shipping Method Code: ' . ($shippingMethod ?: 'N/A'));
        $logger->info('Shipping Method Title: ' . ($shippingDescription ?: 'N/A'));

        $userAgent = $this->request->getServer('HTTP_USER_AGENT');
        $logger->info('Customer User Agent: ' . ($userAgent ?: 'N/A'));

        $deviceInfo = $this->getSimpleDeviceInfo($userAgent);
        $logger->info('Customer Device Type: ' . $deviceInfo['type']);
        $logger->info('Customer Device Name: ' . $deviceInfo['device']);

        if (!$address) {
            $address = $order->getBillingAddress();
        }

        if (!$address || !$address->getPostcode()) {
            return;
        }
        
        $postcode = $address->getPostcode();

        if (!$postcode) {
            $logger->info('Postcode empty. Skipping zone assignment.');
            $logger->info('=============================');
            return;
        }

        $logger->info('Postcode: ' . $postcode);

        $connection = $this->resource->getConnection();

        // Get zone_id from postcode table
        $postcodeTable = $this->resource->getTableName('digital_deliveryzones_postcode');

        $select = $connection->select()
            ->from($postcodeTable, ['zone_id'])
            ->where('postcode = ?', $postcode)
            ->limit(1);

        $zoneId = $connection->fetchOne($select);

        if (!$zoneId) {
            $logger->info('No zone found for postcode.');
            $logger->info('=============================');
            return;
        }

        if ($zoneId) {
            // Get zone name from zone table
            $zoneTable = $this->resource->getTableName('digital_deliveryzones');
            $selectZone = $connection->select()
                ->from($zoneTable, ['name'])
                ->where('deliveryzones_id = ?', $zoneId)
                ->limit(1);

            $zoneName = $connection->fetchOne($selectZone);

            if (!$zoneName) {
                $logger->info('Zone ID exists but zone name not found.');
                $logger->info('=============================');
                return;
            }

            if ($zoneName) {
                $order->setData('delivery_zone', $zoneName);
                $logger->info('Assigned Delivery Zone: ' . $zoneName);
                $logger->info('=============================');
                $order->save();
            }
        }
    }

    private function getSimpleDeviceInfo($userAgent)
    {
        $ua = strtolower((string)$userAgent);

        $deviceType = 'Desktop';
        $deviceName = 'Unknown Desktop';

        if (strpos($ua, 'ipad') !== false) {
            $deviceType = 'Tablet';
            $deviceName = 'Apple iPad';
        } elseif (strpos($ua, 'iphone') !== false) {
            $deviceType = 'Mobile';
            $deviceName = 'Apple iPhone';
        } elseif (strpos($ua, 'android') !== false) {
            if (strpos($ua, 'tablet') !== false || strpos($ua, 'sm-t') !== false) {
                $deviceType = 'Tablet';
                $deviceName = 'Android Tablet';
            } else {
                $deviceType = 'Mobile';
                $deviceName = 'Android Mobile';
            }
        } elseif (strpos($ua, 'windows') !== false) {
            $deviceType = 'Desktop';
            $deviceName = 'Windows PC';
        } elseif (strpos($ua, 'mac os') !== false) {
            $deviceType = 'Desktop';
            $deviceName = 'Mac';
        } elseif (strpos($ua, 'linux') !== false) {
            $deviceType = 'Desktop';
            $deviceName = 'Linux PC';
        }

        return [
            'type'   => $deviceType,
            'device' => $deviceName
        ];
    }
}
