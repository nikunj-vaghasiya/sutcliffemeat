<?php
namespace Digital\DetrackConsignment\Controller\Adminhtml\Order;

use Magento\Backend\App\Action;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\Backend\App\Action\Context;
use Digital\DetrackConsignment\Logger\Logger as DetrackLogger;
use Magento\Store\Model\ScopeInterface;

class CreateConsignment extends Action
{
    protected $orderRepository;
    protected $resourceConnection;
    protected $scopeConfig;
    protected $logger;

    public function __construct(
        Context $context,
        OrderRepositoryInterface $orderRepository,
        ResourceConnection $resourceConnection,
        ScopeConfigInterface $scopeConfig,
        DetrackLogger $logger
    ) {
        parent::__construct($context);
        $this->orderRepository = $orderRepository;
        $this->resourceConnection = $resourceConnection;
        $this->scopeConfig = $scopeConfig;
        $this->logger = $logger;
    }

    public function execute()
    {
        $orderId = $this->getRequest()->getParam('order_id');
        // echo $orderId;
        // echo '<br>';
        if (!$orderId) {
            $this->messageManager->addErrorMessage(__('Order ID is missing.'));
            return $this->_redirect('sales/order/index');
        }

        try {
            $connection = $this->resourceConnection->getConnection();
            $tableName = $this->resourceConnection->getTableName('integration_order');

            $order = $this->orderRepository->get($orderId);
            $incrementId = $order->getIncrementId();

            $deliveryZone = $order->getDeliveryZone();


            if (
                $deliveryZone === 'Southern Highlands and Shoalhaven' ||
                $deliveryZone === 'ACT Regional' ||
                $deliveryZone === 'ACT'
            ) {
                $this->logger->info('Order consignment skipped due to restricted delivery zone: ' . $deliveryZone);
                return $result;
            }

            // Check if order already in integration_order
            $select = $connection->select()
                ->from($tableName)
                ->where('order_id = ?', $incrementId);
            if ($connection->fetchRow($select)) {
                $this->messageManager->addNoticeMessage(__('Detrack consignment already exists for Order #%1', $incrementId));
                return $this->_redirect('sales/order/view', ['order_id' => $orderId]);
            }

            // Parse shipping description for delivery date
            $shippingDescription = $order->getShippingDescription();
            if (preg_match('/\b\d{2}-\d{2}-\d{4}\b/', $shippingDescription, $matches)) {
                $dateParts = explode('-', $matches[0]);
                $deliveryDate = $dateParts[2] . '-' . $dateParts[1] . '-' . $dateParts[0];
            } else {
                $deliveryDate = date('Y-m-d');
            }

            $shippingAddress = $order->getShippingAddress();
            
            $street = implode(' ', $shippingAddress->getStreet());

            $street = rtrim($street, " ,");

            $fullAddress = $street . ', ' .
                           $shippingAddress->getCity() . ', ' .
                           $shippingAddress->getRegion() . ', ' .
                           $shippingAddress->getPostcode();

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


            // echo '<pre>';
            // print_r($payload);

            // die;

            $apiUrl = $this->scopeConfig->getValue('detrackconsignment/general/api_url', ScopeInterface::SCOPE_STORE);
            $apiKey = $this->scopeConfig->getValue('detrackconsignment/general/api_key', ScopeInterface::SCOPE_STORE);

            if (empty($apiUrl) || empty($apiKey)) {
                $this->messageManager->addErrorMessage(__('API credentials are missing.'));
                $this->logger->error('Missing API URL or API Key');
                return $this->_redirect('sales/order/view', ['order_id' => $orderId]);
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
            $this->logger->info('Detrack API response (controller): ' . $response);

            $responseData = json_decode($response, true);
            if (is_array($responseData)) {
                $data = [
                    'order_id' => $incrementId,
                    'api_order_id' => 'SUT' . $incrementId,
                    'api_order_status' => 'success',
                    'message' => 'Detrack API success imported via manual consignment',
                    'error_message' => null,
                    'request_count' => 1,
                    'created_at' => (new \DateTime())->format('Y-m-d H:i:s'),
                    'updated_at' => (new \DateTime())->format('Y-m-d H:i:s'),
                    'is_manual' => 1
                ];
                $connection->insert($tableName, $data);
                $this->messageManager->addSuccessMessage(__('Detrack consignment created for Order #%1', $incrementId));
            } else {
                $this->messageManager->addErrorMessage(__('API response was invalid.'));
            }

        } catch (\Exception $e) {
            $this->logger->error('Detrack Controller Error: ' . $e->getMessage());
            $this->messageManager->addExceptionMessage($e, __('Error creating Detrack consignment.'));
        }

        return $this->_redirect('sales/order/view', ['order_id' => $orderId]);
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Magento_Sales::actions_view');
    }
}
