<?php

namespace Digital\CustomReport\Cron;

use Magento\Sales\Model\ResourceModel\Order\CollectionFactory as OrderCollectionFactory;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Mpdf\Mpdf;
use Digital\CustomReport\Block\Adminhtml\LabelGenerator;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\Filesystem;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;


class GenerateLabels
{
    protected $orderCollectionFactory;
    protected $labelGenerator;
    protected $mpdf;
    protected $fileFactory;
    protected $date;
    protected $messageManager;
    protected $filesystem;
    protected $timezoneInterface;

    public function __construct(
        OrderCollectionFactory $orderCollectionFactory,
        LabelGenerator $labelGenerator,
        Mpdf $mpdf,
        ManagerInterface $messageManager,
        DateTime $date,
        Filesystem $filesystem,
        TimezoneInterface $timezoneInterface
    ) {
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->labelGenerator = $labelGenerator;
        $this->mpdf = $mpdf;
        $this->messageManager = $messageManager;
        $this->date = $date;
        $this->filesystem = $filesystem;
        $this->timezoneInterface = $timezoneInterface;
    }

    public function execute()
    {
        // Set a static date for testing or change to dynamic date
        // $currentDate = $this->date->date('Y-m-d');
        $deliveryDate = new \DateTime('tomorrow', new \DateTimeZone($this->timezoneInterface->getConfigTimezone()));
        $formattedDeliveryDate = $deliveryDate->format('d-m-Y');

        $orders = $this->orderCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('status', ['nin' => ['canceled', 'pending_payment']])
            ->addFieldToFilter('shipping_description', ['like' => '%' . $formattedDeliveryDate . '%']);


        if (!$orders->getSize()) {
            return true;
        }

        // Create one mPDF instance for all orders
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => [100, 60],  // Custom page size
            'orientation' => 'L',   // Landscape orientation
            'margin_top' => 0,      // No top margin
            'margin_bottom' => 0,   // No bottom margin
            'margin_left' => 0,     // No left margin
            'margin_right' => 0     // No right margin
        ]);

        $orderCount = 0;

        // Loop through orders and generate labels
        foreach ($orders as $order) {
            try {
                $orderId = $order->getId();
                $this->messageManager->addNoticeMessage(__('Processing Order ID: %1', $orderId));

                // Generate labels for this order and add it to the same PDF
                $labelsGenerated = $this->labelGenerator->generateLabels($orderId, $mpdf);

                if ($labelsGenerated) {
                    // Add the content to the same PDF, don't create a new file per order
                    // $this->addOrderLabelsToPdf($orderId, $mpdf);
                    $orderCount++;
                    $this->messageManager->addNoticeMessage(__('Labels generated for Order ID: %1', $orderId));
                } else {
                    $this->messageManager->addWarningMessage(__('No valid products for label generation in Order ID: %1', $orderId));
                }
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Error generating labels for Order ID: %1. Error: %2', $orderId, $e->getMessage()));
            }
        }

        // If no orders were processed, show an error message
        if ($orderCount === 0) {
            $this->messageManager->addErrorMessage(__('No orders were found for label generation.'));
        }

        // Save the single PDF after processing all orders
        if ($orderCount > 0) {
            $this->savePdfToFile($mpdf);
        }

        return $this;
    }

    protected function addOrderLabelsToPdf($orderId, Mpdf $mpdf)
    {
        // Generate labels for each order, and add the output to the same PDF
        // Assuming label generation logic is inside 'generateLabels' function in LabelGenerator

        $labelsHtml = $this->labelGenerator->generateLabels($orderId, $mpdf);  // Get the HTML for the label
        $logger = ObjectManager::getInstance()->get(\Psr\Log\LoggerInterface::class);
        $logger->debug('Generated labels for Order ID: ' . $orderId, ['labelsHtml' => $labelsHtml]);
        $mpdf->WriteHTML($labelsHtml);  // This appends the label content into the same PDF
    }

    protected function savePdfToFile(Mpdf $mpdf)
    {
        // $today = date('d-m-Y');
        $dateobj = new \DateTime('tomorrow', new \DateTimeZone($this->timezoneInterface->getConfigTimezone()));
        $tommorow = $dateobj->format('d-m-Y');
        // echo $tommorow;die;

        // echo $today;die;
        // Get the absolute path to var/reports/
        $directory = $this->filesystem->getDirectoryWrite(DirectoryList::VAR_DIR);
        $reportsDirectory = $directory->getAbsolutePath('reports/'.$tommorow.'/');

        // Check if the reports directory exists, if not, create it
        if (!$directory->isDirectory($reportsDirectory)) {
            $directory->create($reportsDirectory);
        }

        // Generate the file name for the single PDF
        // $filePath = $reportsDirectory . 'labels_' . date('Y-m-d_H-i-s') . '.pdf';
        // $filePath = $reportsDirectory . 'labels_' . $tommorow . '_' . date('H-i-s') . '.pdf';
        $filePath = $reportsDirectory . 'labels_' . $tommorow . '.pdf';

        try {
            // Save the final single PDF for all orders
            $mpdf->Output($filePath, \Mpdf\Output\Destination::FILE);
            $this->messageManager->addSuccessMessage(__('All labels saved to PDF: %1', $filePath));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(__('Error saving PDF. Error: %1', $e->getMessage()));
        }
    }
}
