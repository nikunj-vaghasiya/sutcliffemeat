<?php
namespace Digital\DetrackConsignment\Cron;

use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Filesystem;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\Translate\Inline\StateInterface;
use Magento\Framework\App\State;
use Psr\Log\LoggerInterface;
use Laminas\Mime\Mime;
use Laminas\Mime\Part as MimePart;
use Laminas\Mime\Message as MimeMessage;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class EmailDetrackLabels
{
    protected $transportBuilder;
    protected $storeManager;
    protected $inlineTranslation;
    protected $logger;
    protected $filesystem;
    protected $appState;
    protected $date;
    protected $timezone;
    protected $scopeConfig;

    public function __construct(
        TransportBuilder $transportBuilder,
        StoreManagerInterface $storeManager,
        StateInterface $inlineTranslation,
        LoggerInterface $logger,
        Filesystem $filesystem,
        State $appState,
        DateTime $date,
        TimezoneInterface $timezone,
        ScopeConfigInterface $scopeConfig
    ) {
        $this->transportBuilder = $transportBuilder;
        $this->storeManager = $storeManager;
        $this->inlineTranslation = $inlineTranslation;
        $this->logger = $logger;
        $this->filesystem = $filesystem;
        $this->appState = $appState;
        $this->date = $date;
        $this->timezone = $timezone;
        $this->scopeConfig = $scopeConfig;
    }

    public function execute()
    {
        $this->logger->info('EmailDetrackLabels cron started.');
        // echo 7781;die;

        try {
            try {
                $this->appState->setAreaCode('frontend');
            } catch (\Magento\Framework\Exception\LocalizedException $e) {
                // Area code already set
            }

            $recipientEmail = $this->scopeConfig->getValue(
                'digitalcustomreport/general/automation_email',
                ScopeInterface::SCOPE_STORE
            );

            if (empty($recipientEmail)) {
                return false;
            }
        
            $deliveryDate = new \DateTime('tomorrow', new \DateTimeZone($this->timezone->getConfigTimezone()));
            $formattedDeliveryDate = $deliveryDate->format('d-m-Y');
            // echo $recipie

            $reportPath = BP . '/var/detrack_labels/' . $formattedDeliveryDate;
            // echo "\n";
            // echo $reportPath;

            if (!is_dir($reportPath)) {
                // echo "in if";
                $this->logger->info("Directory not found: $reportPath");
                return;
            }
            // die;

            $files = glob($reportPath . '/*.pdf');
            if (empty($files)) {
                $this->logger->info("No files found in $reportPath");
                return;
            }

            $this->inlineTranslation->suspend();

            $store = $this->storeManager->getStore();

            // Create the body part using Mime
            $bodyMessage = new MimeMessage();
            $textPart = new MimePart("Please Find Tomorrow's Detrack Labels Attached.");
            $textPart->type = Mime::TYPE_TEXT;
            $bodyMessage->addPart($textPart);

            foreach ($files as $filePath) {
                $fileName = basename($filePath);
                $content = file_get_contents($filePath);

                if ($content !== false) {
                    $attachment = new MimePart($content);
                    $attachment->type = 'application/pdf';
                    $attachment->disposition = Mime::DISPOSITION_ATTACHMENT;
                    $attachment->encoding = Mime::ENCODING_BASE64;
                    $attachment->filename = $fileName;

                    $bodyMessage->addPart($attachment);
                    $this->logger->info("Attached file: $fileName");
                } else {
                    $this->logger->warning("Failed to read file: $filePath");
                }
            }

            $finalTransport = $this->transportBuilder
                ->setTemplateIdentifier('automation_detrack_label_email_template')
                ->setTemplateOptions([
                    'area' => \Magento\Framework\App\Area::AREA_FRONTEND,
                    'store' => $store->getId(),
                ])
                ->setTemplateVars([
                    'message' => "Please Find Tomorrow's Detrack Labels Attached.",
                    'today_date' => $formattedDeliveryDate,
                    'store' => $this->storeManager->getStore(),
                ])
                ->setFromByScope('sales')
                ->addTo($recipientEmail)
                ->addCc('brenda@sutcliffemeat.com.au')
                ->getTransport();

            $message = $finalTransport->getMessage();
            $message->setBody($bodyMessage);

            $finalTransport->sendMessage();

            $this->inlineTranslation->resume();
            $this->logger->info('Email with Detrack labels sent successfully.');
        } catch (\Exception $e) {
            $this->logger->error('Error in EmailDetrackLabels: ' . $e->getMessage());
        }
    }
}
