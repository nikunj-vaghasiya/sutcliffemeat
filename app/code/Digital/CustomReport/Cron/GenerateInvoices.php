<?php
namespace Digital\CustomReport\Cron;

use Magento\Framework\App\State;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory as OrderCollectionFactory;
use Magento\Sales\Model\Order\Pdf\Invoice as InvoicePdf;
use Magento\Sales\Model\Order\InvoiceRepository;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Filesystem;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Magento\Sales\Model\ResourceModel\Order\Invoice\CollectionFactory;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;

class GenerateInvoices
{
    protected $appState;
    protected $orderCollectionFactory;
    protected $invoicePdf;
    protected $invoiceRepository;
    protected $filesystem;
    protected $date;
    protected $collectionFactory;
    protected $timezone;

    public function __construct(
        State $appState,
        OrderCollectionFactory $orderCollectionFactory,
        InvoicePdf $invoicePdf,
        InvoiceRepository $invoiceRepository,
        Filesystem $filesystem,
        DateTime $date,
        CollectionFactory $collectionFactory,
        TimezoneInterface $timezone
    ) {
        $this->appState = $appState;
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->invoicePdf = $invoicePdf;
        $this->invoiceRepository = $invoiceRepository;
        $this->filesystem = $filesystem;
        $this->date = $date;
        $this->collectionFactory = $collectionFactory;
        $this->timezone = $timezone;
    }

    public function execute()
    {
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/customgenerateinvoice.log');
        $logger = new \Zend_Log();
        $logger->addWriter($writer);

        // Add log entries
        $logger->info('========= Generate Invoice Cron Started =========');
        // $this->appState->setAreaCode('adminhtml');
        try {
            $this->appState->setAreaCode('adminhtml');
            // $this->appState->setAreaCode(\Magento\Framework\App\Area::AREA_GLOBAL);
            $logger->info('try block ');
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            $logger->info('catch block ');
        }

        // Get tomorrow's date and format it as d-m-Y
        $deliveryDate = new \DateTime('tomorrow', new \DateTimeZone($this->timezone->getConfigTimezone()));
        $formattedDeliveryDate = $deliveryDate->format('d-m-Y');
        $logger->info('Delivery Date: ' . $formattedDeliveryDate);


        // Fetch valid orders
        $orders = $this->orderCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('status', ['nin' => ['canceled','pending_payment','closed','complete']]);

        // $logger->info('Fetched Orders Count: ' . $orders->getSize());


        $matchingOrderIds = [];

        foreach ($orders as $order) {
            $desc = $order->getShippingDescription();
            if ($desc && strpos($desc, $formattedDeliveryDate) !== false) {
                $matchingOrderIds[] = $order->getId();
            }
        }


        if (empty($matchingOrderIds)) {
            $logger->info('empty matchingOrderIds: ');
            return true;
        }

        $logger->info('Total Matched Orders: ' . count($matchingOrderIds));
        $invoicesCollection = $this->collectionFactory->create()
            ->addFieldToFilter('order_id', ['in' => $matchingOrderIds]);

        if (!$invoicesCollection->getSize()) {
             $logger->info('No invoices found for matched orders.');
            return true;
        }

        $pdf = $this->invoicePdf->getPdf($invoicesCollection->getItems());

        // $today = date('d-m-Y');

        $dateobj = new \DateTime('tomorrow', new \DateTimeZone($this->timezone->getConfigTimezone()));
        $tommorow = $dateobj->format('d-m-Y');

        // $fileName = 'invoices_' . $tommorow . '_' . date('H-i-s') . '.pdf';
        $fileName = 'invoices_' . $tommorow . '.pdf';

        $directory = $this->filesystem->getDirectoryWrite(DirectoryList::VAR_DIR);
        $reportsDirectory = $directory->getAbsolutePath('reports/'.$tommorow.'/');

        if (!$directory->isDirectory($reportsDirectory)) {
            $directory->create($reportsDirectory);
        }

        $filePath = $reportsDirectory . $fileName;
        try {
            file_put_contents($filePath, $pdf->render());
            $logger->info('Invoice PDF saved to: ' . $filePath);
        } catch (\Exception $e) {
            $logger->err('Failed to save PDF: ' . $e->getMessage());
        }
        $logger->info('========= Generate Invoice Cron End =========');
        return true;
    }
}
