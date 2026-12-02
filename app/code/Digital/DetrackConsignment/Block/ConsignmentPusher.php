<?php
namespace Digital\DetrackConsignment\Block;

use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Psr\Log\LoggerInterface;
use Magento\Store\Model\ScopeInterface;
use Digital\DetrackConsignment\Logger\Logger as DetrackLogger;

class ConsignmentPusher
{
    protected $orderRepository;
    protected $resourceConnection;
    protected $scopeConfig;
    protected $logger;

    public function __construct(
        OrderRepositoryInterface $orderRepository,
        ResourceConnection $resourceConnection,
        ScopeConfigInterface $scopeConfig,
        DetrackLogger $logger
    ) {
        $this->orderRepository = $orderRepository;
        $this->resourceConnection = $resourceConnection;
        $this->scopeConfig = $scopeConfig;
        $this->logger = $logger;
    }

    /**
     * Push an order to Detrack
     * @param int $orderId
     * @return bool
     */
    public function pushOrder($orderId)
    {
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/pushorder.log');
        $pushorderlogger = new \Zend_Log();
        $pushorderlogger->addWriter($writer);
 
        $pushorderlogger->info('=========================================================================');
        $this->logger->info('============================================================================');
        try {
            $connection = $this->resourceConnection->getConnection();
            $tableName = $this->resourceConnection->getTableName('integration_order');

            $order = $this->orderRepository->get($orderId);
            $this->logger->info('Order ID :- '.$orderId);
            $incrementId = $order->getIncrementId();

            $deliveryZone = $order->getDeliveryZone();
            if (
                $deliveryZone === 'Southern Highlands and Shoalhaven' ||
                $deliveryZone === 'ACT Regional' ||
                $deliveryZone === 'ACT'
            ) {
                $pushorderlogger->info("Skipped order {$incrementId} due to restricted zone.");
                return false;
            }

            // Check if already pushed
            $select = $connection->select()
                ->from($tableName, ['order_id'])
                ->where('order_id = ?', $incrementId)
                ->limit(1);
            if ($connection->fetchOne($select)) {
                $pushorderlogger->info("Order {$incrementId} already exists in integration_order.");
                return false;
            }

            // Shipping info
            $shippingAddress = $order->getShippingAddress();
            if (!$shippingAddress) return false;

            $street = rtrim(implode(' ', $shippingAddress->getStreet()), " ,");
            $fullAddress = $street . ', ' .
                           $shippingAddress->getCity() . ', ' .
                           $shippingAddress->getRegion() . ', ' .
                           $shippingAddress->getPostcode();

            $shippingDescription = $order->getShippingDescription();
            if (preg_match('/\b\d{2}-\d{2}-\d{4}\b/', $shippingDescription, $matches)) {
                $dateParts = explode('-', $matches[0]);
                $deliveryDate = $dateParts[2] . '-' . $dateParts[1] . '-' . $dateParts[0];
            } else {
                $deliveryDate = date('Y-m-d');
            }

            $orderNote = '';
            foreach ($order->getStatusHistories() as $history) {
                if ($history->getComment() && $history->getIsCustomerNotified()) {
                    $orderNote = $history->getComment();
                    break;
                }
            }

            $payload = [
                "data" => [
                    "do_number" => "SUT" . $incrementId,
                    "date" => $deliveryDate,
                    "address" => $fullAddress,
                    "deliver_to_collect_from" => $order->getCustomerName(),
                    "phone_number" => $order->getBillingAddress()->getTelephone(),
                    "notify_email" => $order->getCustomerEmail(),
                    "group_name" => "SUTCLIFFE MEATS",
                    "primary_job_status" => "dispatched",
                    "zone" => $deliveryZone,
                    "instructions" => $orderNote,
                    "company_name" => "Sutcliffe Meats",
                    "number_of_shipping_labels" => "1",
                    "time_window_from" => "07:00",
                    "time_window_to" => "17:00",
                    "weight" => "20",
                    "cartons" => "1",
                    "items_count" => "",
                    "items" => []
                ]
            ];

            $apiUrl = $this->scopeConfig->getValue('detrackconsignment/general/api_url', ScopeInterface::SCOPE_STORE);
            $apiKey = $this->scopeConfig->getValue('detrackconsignment/general/api_key', ScopeInterface::SCOPE_STORE);

            if (empty($apiUrl) || empty($apiKey)) {
                $pushorderlogger->error("API URL or API Key missing for Detrack");
                return false;
            }

            $ch = curl_init($apiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Content-Type: application/json",
                "X-API-KEY: $apiKey"
            ]);
            $response = curl_exec($ch);
            curl_close($ch);
            $this->logger->info('Detrack Payload: ' . json_encode($payload));
            $this->logger->info('Detrack API response (plugin): ' . $response);

            $responseData = json_decode($response, true);
            if (!is_array($responseData)) return false;

            $connection->insert($tableName, [
                'order_id' => $incrementId,
                'api_order_id' => 'SUT' . $incrementId,
                'api_order_status' => 'success',
                'message' => 'Detrack API success',
                'error_message' => null,
                'request_count' => 1,
                'is_manual' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $this->logger->info('Inserted record into integration_order for Order ID: ' . $order->getIncrementId());

            $pushorderlogger->info("Order {$incrementId} pushed to Detrack successfully.");
            return true;

        } catch (\Exception $e) {
            $pushorderlogger->error("Error pushing order {$orderId}: " . $e->getMessage());
            return false;
        }
    }
}
