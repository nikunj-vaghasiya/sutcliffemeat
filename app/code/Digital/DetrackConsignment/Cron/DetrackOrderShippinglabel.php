<?php
namespace Digital\DetrackConsignment\Cron;

use Digital\DetrackConsignment\Logger\OrderShippingLabelLogger;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Framework\App\State;



class DetrackOrderShippinglabel
{
    protected $logger;
    protected $scopeConfig;
    protected $timezone;
    protected $appState;

    public function __construct(
        OrderShippingLabelLogger $logger,
        ScopeConfigInterface $scopeConfig,
        TimezoneInterface $timezone,
        State $appState
    ) {
        $this->logger = $logger;
        $this->scopeConfig = $scopeConfig;
        $this->timezone = $timezone;
        $this->appState = $appState;
    }

    public function execute()
    {
        $this->logger->info('=== Running OrderShippingLabelLogger Cron ===');
         try {
            $this->appState->setAreaCode('adminhtml');
            $this->logger->info('Area code set to adminhtml');
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            $this->logger->info('Area code was already set: ' . $e->getMessage());
        }
        // echo "File called";
        // return;

        try {
            // API endpoint
            $apiUrl = "https://app.detrack.com/api/v2/dn/jobs/bulk/export";

            // Get API key from store config
            $apiKey = $this->scopeConfig->getValue(
                'detrackconsignment/general/api_key',
                ScopeInterface::SCOPE_STORE
            );

            if (empty($apiKey)) {
                $this->logger->error('API Key is not configured.');
                return;
            }

            // Get today's date dynamically
            // $today = $this->timezone->date()->format('Y-m-d');
            $today = $this->timezone->date(new \DateTime('+1 day'))->format('Y-m-d');
            // echo $today;
            // die;
            // $today = '2025-08-21';



            $jobsUrl = "https://app.detrack.com/api/v2/dn/jobs?date=" . urlencode($today);

            $chgetconsignment = curl_init();
            curl_setopt_array($chgetconsignment, [
                CURLOPT_URL => $jobsUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'x-api-key: ' . $apiKey
                ],
            ]);
            $jobsResponse = curl_exec($chgetconsignment);
            curl_close($chgetconsignment);

            if ($jobsResponse === false) {
                $this->logger->error("Failed to fetch jobs from Detrack for {$today}");
                return;
            }

            $jobsData = json_decode($jobsResponse, true);

            // $this->logger->info('$jobsData'.print_r($jobsData,1));

            // echo '<pre>';
            // print_r($jobsData);
            // return;


            if (!isset($jobsData['data']) || empty($jobsData['data'])) {
                $this->logger->warning("No consignments found for {$today}. Skipping PDF generation.");
                return;
            }


            $doNumbers = array_map(fn($job) => $job['do_number'], $jobsData['data']);
            // echo '<pre>';
            // print_r($doNumbers);
            // $doNumbers = array_values(array_filter($doNumbers, fn($num) => preg_match('/^SUT\d+$/', $num)));

            $doNumbers = array_values(array_filter($doNumbers, function ($num) {
                return preg_match('/^SUT[a-zA-Z0-9]+$/', $num);
            }));


            $this->logger->info('Filtered DO numbers: ' . print_r($doNumbers, true));


            // echo '<pre>';
            // print_r($doNumbers);
            // die;


            // Prepare POST payload (no do_numbers, only date)
            $postData = [
                "data" => [
                    "query" => [
                        "date"       => $today,
                        "do_numbers" => $doNumbers
                    ],
                    "document" => "shipping-labels"
                ]
            ];

            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $apiUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode($postData),
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'x-api-key: ' . $apiKey
                ],
            ]);

            $response = curl_exec($ch);
            if (curl_errno($ch)) {
                $this->logger->error('cURL error: ' . curl_error($ch));
            }
            curl_close($ch);

            $this->logger->info("Detrack API Response: $response");

            // Optionally decode JSON for further processing
            $data = json_decode($response, true);
            if (!isset($data['status_url'])) {
                $this->logger->error('No status_url found in first API response.');
                return;
            }

            // echo '<pre>';
            // print_r($data);
            // die;

            $statusUrl = $data['status_url'];
            $this->logger->info("Detrack API Second Call statusUrl: $statusUrl");

            // === Second cURL: Check Export Status ===
            sleep(5);

            $maxRetries = 10;
            $downloadUrl = null;

            for ($i = 0; $i < $maxRetries; $i++) {
                $ch2 = curl_init();
                curl_setopt_array($ch2, [
                    CURLOPT_URL => $statusUrl,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_CUSTOMREQUEST => 'GET',
                    CURLOPT_HTTPHEADER => [
                        'Content-Type: application/json',
                        'x-api-key: ' . $apiKey
                    ],
                ]);
                $statusResponse = curl_exec($ch2);
                curl_close($ch2);

                $this->logger->info("Status check #".($i+1).": $statusResponse");

                $statusData = json_decode($statusResponse, true);

                if (!empty($statusData['download_url']) && $statusData['status'] === 'completed') {
                    $downloadUrl = $statusData['download_url'];
                    break;
                }

                sleep(3); // Wait before trying again
            }

            if ($downloadUrl) {
                $this->logger->info("Download URL: $downloadUrl");
            } else {
                $this->logger->warning("Export did not complete in time.");
            }

            $downloadUrl = $downloadUrl; // from the API response
            if ($downloadUrl) {
                $this->logger->info("Download URL: $downloadUrl");

                // Download file
                $pdfContent = @file_get_contents($downloadUrl);
                if ($pdfContent === false || strlen($pdfContent) === 0) {
                    $this->logger->warning("No data found for PDF. Skipping file save.");
                    return;
                }

                // $foldername = $this->timezone->date()->format('d-m-Y');
                $foldername = $this->timezone->date(new \DateTime('+1 day'))->format('d-m-Y');
                // Path where you want to store the PDF in Magento
                $directoryPath = BP . '/var/detrack_labels/' . $foldername . '/';
                $fileName = 'shipping-labels-' . $foldername . '.pdf';
                $filePath = $directoryPath . $fileName;

                // Make sure directory exists
                if (!is_dir($directoryPath)) {
                    mkdir($directoryPath, 0775, true);
                }

                // Save file
                if (file_put_contents($filePath, $pdfContent) !== false) {
                    $this->logger->info("PDF saved successfully: " . $filePath);
                } else {
                    $this->logger->error("Failed to save PDF to: " . $filePath);
                }
            } else {
                $this->logger->warning("No download URL returned — PDF will not be created.");
            }

        } catch (\Exception $e) {
            $this->logger->error('DetrackOrderShippinglabel Cron Exception: ' . $e->getMessage());
        }


        $this->logger->info('=== Detrack OrderShippingLabelLogger Cron Finished ===');
    }
}
