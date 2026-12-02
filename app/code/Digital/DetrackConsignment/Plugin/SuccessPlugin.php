<?php
namespace Digital\DetrackConsignment\Plugin;

use Magento\Checkout\Model\Session;
use Magento\Sales\Api\OrderRepositoryInterface;
use Digital\DetrackConsignment\Logger\Logger as DetrackLogger;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\ResourceConnection;


class SuccessPlugin
{
    protected $checkoutSession;
    protected $orderRepository;
    protected $logger;
    protected $scopeConfig;
    protected $resourceConnection;


    public function __construct(
        Session $checkoutSession,
        OrderRepositoryInterface $orderRepository,
        DetrackLogger $logger,
        ScopeConfigInterface $scopeConfig,
        ResourceConnection $resourceConnection
    ) {
        $this->checkoutSession = $checkoutSession;
        $this->orderRepository = $orderRepository;
        $this->logger = $logger;
        $this->scopeConfig = $scopeConfig;
        $this->resourceConnection = $resourceConnection;
    }

    public function afterExecute(
        \Magento\Checkout\Controller\Onepage\Success $subject,
        $result
    ) {
        $this->logger->info('============================================================================');
        try {
            $connection = $this->resourceConnection->getConnection();
            $tableName = $this->resourceConnection->getTableName('integration_order');
            $orderId = $this->checkoutSession->getLastOrderId();
            if (!$orderId) {
                return $result;
            }
            $this->logger->info('Order ID :- '.$orderId);

            $order = $this->orderRepository->get($orderId);

            $deliveryZone = $order->getDeliveryZone();

            if (
                $deliveryZone === 'Southern Highlands and Shoalhaven' ||
                $deliveryZone === 'ACT Regional' ||
                $deliveryZone === 'ACT'
            ) {
                $this->logger->info('Order consignment skipped due to restricted delivery zone: ' . $deliveryZone);
                return $result;
            }


            $select = $connection->select()
                ->from($tableName)
                ->where('order_id = ?', $orderId);
            $existingRow = $connection->fetchRow($select);

            if ($existingRow) {
                $this->logger->info('Already exist Order ID :- '.$orderId);
                return $result;
            }

            $shippingDescription = $order->getShippingDescription();

            $deliveryDate = null;

            $shippingAddress = $order->getShippingAddress();
            
            if (!$shippingAddress || !$shippingAddress->getId()) {
                $this->logger->info('Order has no shipping address. Skipping consignment for Order ID: ' . $orderId);
                return $result;
            }

            if (preg_match('/\b\d{2}-\d{2}-\d{4}\b/', $shippingDescription, $matches)) {
                $dateParts = explode('-', $matches[0]); 
                $deliveryDate = $dateParts[2] . '-' . $dateParts[1] . '-' . $dateParts[0]; 
            } else {
                $deliveryDate = date('Y-m-d');
            }

            $street = implode(' ', $shippingAddress->getStreet());

            $street = rtrim($street, " ,");


            $fullAddress = $street . ', ' .
                           $shippingAddress->getCity() . ', ' .
                           $shippingAddress->getRegion() . ', ' .
                           $shippingAddress->getPostcode();

            $orderNote = '';
            $orderNote = '';
            $statusHistories = $order->getStatusHistories();

            if (!empty($statusHistories)) {
                foreach ($statusHistories as $history) {
                    if ($history->getComment() && $history->getIsCustomerNotified()) {
                        $orderNote = $history->getComment();
                        break;
                    }
                }
            }

            $payload = [
                "data" => [
                    "do_number" => "SUT" . $order->getIncrementId(),
                    "date" => $deliveryDate,
                    "address" => $fullAddress,
                    "deliver_to_collect_from" => $order->getCustomerName(),
                    "phone_number" => $order->getBillingAddress()->getTelephone(),
                    "notify_email" => $order->getCustomerEmail(),
                    "group_name" => "SUTCLIFFE MEATS",
                    "primary_job_status" => "dispatched",
                    "zone" => $deliveryZone,
                    "instructions" => $orderNote,
                    "company_name" =>"Sutcliffe Meats",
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
                $this->logger->error('Detrack Plugin Error: API URL or API Key not configured');
                return $result;
            }

            $ch = curl_init($apiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Content-Type: application/json",
                "X-API-KEY: " . $apiKey
            ]);
            $response = curl_exec($ch);
            curl_close($ch);
            $this->logger->info('Detrack Payload: ' . json_encode($payload));
            $this->logger->info('Detrack API response (plugin): ' . $response);
            $responseData = json_decode($response, true);
            if (is_array($responseData)) {
                 $data = [
                    'order_id' => $order->getIncrementId(),
                    'api_order_id' => 'SUT' . $order->getIncrementId(),
                    'api_order_status' => 'success',
                    'message' => 'Detrack API success',
                    'error_message' => null,
                    'request_count' => 1,
                    'created_at' => (new \DateTime())->format('Y-m-d H:i:s'),
                    'updated_at' => (new \DateTime())->format('Y-m-d H:i:s')
                ];
                $connection->insert($tableName, $data);
                $this->logger->info('Inserted record into integration_order for Order ID: ' . $order->getIncrementId());
            }


        } catch (\Exception $e) {
            $this->logger->error('Detrack Plugin Error: ' . $e->getMessage());
        }
        $this->logger->info('============================================================================');
        return $result;
    }
}
