<?php
namespace Digital\DetrackConsignment\Cron;

use Magento\Framework\App\ResourceConnection;
use Digital\DetrackConsignment\Logger\OrderCompleteLogger;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Sales\Model\Order;
use Magento\Framework\App\State;
use Magento\Sales\Model\OrderFactory;



class DetrackOrderComplete
{
    protected $resourceConnection;
    protected $logger;
    protected $scopeConfig;
    protected $timezone;
    protected $orderRepository;
    protected $appState;
    protected $orderFactory;



    public function __construct(
        ResourceConnection $resourceConnection,
        OrderCompleteLogger $logger,
        ScopeConfigInterface $scopeConfig,
        TimezoneInterface $timezone,
        OrderRepositoryInterface $orderRepository,
        State $appState,
        OrderFactory $orderFactory
    ) {
        $this->resourceConnection = $resourceConnection;
        $this->logger = $logger;
        $this->scopeConfig = $scopeConfig;
        $this->timezone = $timezone;
        $this->orderRepository = $orderRepository;
        $this->appState = $appState;
        $this->orderFactory = $orderFactory;
    }

    public function execute()
    {
        $this->logger->info('=== Running DetrackOrderComplete Cron ===');
         try {
            $this->appState->setAreaCode('adminhtml');
            $this->logger->info('Area code set to adminhtml');
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            $this->logger->info('Area code was already set: ' . $e->getMessage());
        }

        try {
            $today = $this->timezone->date()->format('Y-m-d');
            // $today = '2025-08-29';
            $groupName = urlencode('SUTCLIFFE MEATS');
            // $this->logger->info($apiUrl);
            // echo $apiUrl;die;
            $apiKey = $this->scopeConfig->getValue('detrackconsignment/general/api_key', ScopeInterface::SCOPE_STORE);

            if (empty($apiKey)) {
                $this->logger->error('API Key is not configured.');
                return;
            }

            $limit  = 250;
            $offset = 0;

            // $apiUrl = "https://app.detrack.com/api/v2/dn/jobs?date={$today}&type=Delivery&status=completed&&group_name={$groupName}";

            do {

                $apiUrl = "https://app.detrack.com/api/v2/dn/jobs?date={$today}&type=Delivery&status=completed&&group_name={$groupName}&limit={$limit}&offset={$offset}";
                $this->logger->info($apiUrl);
                $ch = curl_init($apiUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    "X-API-KEY: {$apiKey}",
                    "Content-Type: application/json"
                ]);
                $response = curl_exec($ch);
                curl_close($ch);

                $this->logger->info("Detrack API Response: $response");

                $data = json_decode($response, true);
                // $this->logger->info("Detrack API Response data:",print_r($data,1));
                // die;
                // return;
                // if (!isset($data['data']) || !is_array($data['data'])) {
                //     $this->logger->error("Invalid Detrack response structure.");
                //     return;
                // }

                if (!isset($data['data']) || !is_array($data['data'])) {
                    $this->logger->error("Invalid Detrack response structure.");
                    break;
                }

                foreach ($data['data'] as $job) {
                    $doNumber = $job['do_number'] ?? null;

                    // echo $doNumber;
                    // echo '<br>';

                    if (!$doNumber || strpos($doNumber, 'SUT') !== 0) {
                        $this->logger->info("Invalid or missing DO Number: $doNumber");
                        continue;
                    }

                    $incrementId = str_replace('SUT', '', $doNumber);

                    // if($incrementId != "000023062") {
                    //     continue;
                    // }


                    try {
                        // $order = $this->orderRepository->get($incrementId);
                        $order = $this->orderFactory->create()->loadByIncrementId($incrementId);

                        if (!$order->getId()) {
                            $this->logger->warning("Order with increment ID $incrementId not found.");
                            continue;
                        }
                        $this->logger->info($order->getId());
                        $this->logger->info($order->getStatus());
                        if ($order->getStatus() === Order::STATE_COMPLETE) {
                            $this->logger->info("Order $incrementId is already complete.");
                            continue;
                        }

                        // Change status to complete
                        $order->setState(Order::STATE_COMPLETE)->setStatus(Order::STATE_COMPLETE);
                        $this->orderRepository->save($order);

                        $this->logger->info("Order $incrementId marked as complete.");
                    } catch (\Exception $e) {
                        $this->logger->error("Error updating order $incrementId: " . $e->getMessage());
                    }
                }

                $offset += $limit;

            } while (count($data['data']) === $limit);

        } catch (\Exception $e) {
            $this->logger->error('DetrackOrderComplete Cron Exception: ' . $e->getMessage());
        }

        $this->logger->info('=== DetrackOrderComplete Cron Finished ===');
    }
}
