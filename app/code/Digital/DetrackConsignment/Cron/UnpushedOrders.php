<?php
namespace Digital\DetrackConsignment\Cron;

use Magento\Sales\Model\ResourceModel\Order\CollectionFactory;
use Psr\Log\LoggerInterface;
use Digital\DetrackConsignment\Block\ConsignmentPusher;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class UnpushedOrders
{
    protected $orderCollectionFactory;
    protected $logger;
    protected $consignmentPusher;
    protected $transportBuilder;
    protected $scopeConfig;

    public function __construct(
        CollectionFactory $orderCollectionFactory,
        LoggerInterface $logger,
        ConsignmentPusher $consignmentPusher,
        TransportBuilder $transportBuilder,
        ScopeConfigInterface $scopeConfig
    ) {
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->logger = $logger;
        $this->consignmentPusher = $consignmentPusher;
        $this->transportBuilder = $transportBuilder;
        $this->scopeConfig = $scopeConfig;
    }

    public function execute()
    {
        $today = date('Y-m-d');

        // Load today's orders excluding canceled, pending_payment, closed, complete
        $orders = $this->orderCollectionFactory->create()
            ->addFieldToSelect(['entity_id', 'increment_id'])
            ->addFieldToFilter('status', ['nin' => ['canceled', 'pending_payment','closed','complete']])
            ->addFieldToFilter('created_at', ['from' => $today . ' 00:00:00'])
            ->addFieldToFilter('created_at', ['to'   => $today . ' 23:59:59']);

        $successOrders = [];
        $alreadyPushedOrders = [];
        $failedOrders = [];

        foreach ($orders as $order) {
            $incrementId = $order->getIncrementId();

            if ($order->getIsVirtual()) {
                $this->logger->info("Skipping virtual order: " . $incrementId);
                continue;
            }
            // echo $order->getId();
            // echo "\n";
            $result = $this->consignmentPusher->pushOrder($order->getId());

            if ($result) {
                $successOrders[] = $incrementId;
            } else {
                // Check if already exists in integration_order table
                $alreadyPushedOrders[] = $incrementId;
            }
        }
        // die;

        // Send daily report
        // $this->sendEmailReport($successOrders, $alreadyPushedOrders, $failedOrders);

        return true;
    }

    // protected function sendEmailReport($success, $already, $failed)
    // {
    //     try {
    //         $recipient = $this->scopeConfig->getValue(
    //             'detrackconsignment/general/report_email',
    //             ScopeInterface::SCOPE_STORE
    //         );

    //         if (empty($recipient)) {
    //             $this->logger->error("Detrack Report Email missing.");
    //             return;
    //         }

    //         $subject = "Detrack Daily Report - " . date('Y-m-d');

    //         $bodyText = "Detrack API Daily Summary\n\n";

    //         $bodyText .= "Successfully Pushed Orders:\n";
    //         $bodyText .= empty($success) ? "- None\n" : implode(", ", $success) . "\n";

    //         $bodyText .= "\nAlready Pushed Orders:\n";
    //         $bodyText .= empty($already) ? "- None\n" : implode(", ", $already) . "\n";

    //         $bodyText .= "\nFailed to Push:\n";
    //         $bodyText .= empty($failed) ? "- None\n" : implode(", ", $failed) . "\n";

    //         // --- Build MIME Body ---
    //         $mimeMessage = new \Laminas\Mime\Message();

    //         $textPart = new \Laminas\Mime\Part($bodyText);
    //         $textPart->type = \Laminas\Mime\Mime::TYPE_TEXT;
    //         $mimeMessage->addPart($textPart);

    //         // ---- Build Transport via Template (Magento requires this) ---
    //         $transport = $this->transportBuilder
    //             ->setTemplateIdentifier('automation_label_email_template') // reusing same working template
    //             ->setTemplateOptions([
    //                 'area' => \Magento\Framework\App\Area::AREA_FRONTEND,
    //                 'store' => 1,
    //             ])
    //             ->setTemplateVars([
    //                 'message' => nl2br($bodyText),
    //                 'custom_subject' => $subject,
    //             ])
    //             ->setFromByScope('sales')
    //             ->addTo($recipient)
    //             ->getTransport();

    //         // Replace body + subject
    //         $message = $transport->getMessage();
    //         $message->setSubject($subject);
    //         $message->setBody($mimeMessage);

    //         // Send
    //         $transport->sendMessage();

    //         $this->logger->info("Detrack Daily Report email sent to: $recipient");

    //     } catch (\Exception $e) {
    //         $this->logger->error("Failed to send Detrack report email: " . $e->getMessage());
    //     }
    // }

}
