<?php
namespace Digital\CustomReport\Controller\Adminhtml\Order;

use Digital\CustomReport\Block\Adminhtml\LabelGenerator;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Framework\App\Response\Http\FileFactory;
use Magento\Backend\App\Action;
use Mpdf\Mpdf;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;


class MassPrintLabel extends Action
{
    protected $labelGenerator;
    protected $orderRepository;
    protected $fileFactory;
    protected $productCollectionFactory;

    public function __construct(
        Action\Context $context,
        OrderRepositoryInterface $orderRepository,
        FileFactory $fileFactory,
        LabelGenerator $labelGenerator,
        ProductCollectionFactory $productCollectionFactory
    ) {
        parent::__construct($context);
        $this->orderRepository = $orderRepository;
        $this->fileFactory = $fileFactory;
        $this->labelGenerator = $labelGenerator;
        $this->productCollectionFactory = $productCollectionFactory;
    }

    public function execute()
    {
        $orderIds = $this->getRequest()->getParam('selected');
        if (!is_array($orderIds) || empty($orderIds)) {
            $this->messageManager->addErrorMessage(__('Please select order(s).'));
            return $this->_redirect('sales/order/index');
        }

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => [100, 60],
            'orientation' => 'L',
            'margin_top' => 0,
            'margin_bottom' => 0,
            'margin_left' => 0,
            'margin_right' => 0
        ]);

        $anyLabelsGenerated = false;
        $orderCount = count($orderIds);

        foreach ($orderIds as $index => $orderId) {
            try {
                $order = $this->orderRepository->get($orderId);
                $skus = [];

                $excludedStatuses = ['canceled', 'pending_payment', 'closed', 'complete'];
                if (in_array($order->getStatus(), $excludedStatuses)) {
                    continue;
                }

                foreach ($order->getAllItems() as $item) {
                    if (in_array($item->getProductType(), ['configurable', 'bundle']) && !$item->getParentItemId()) {
                        continue;
                    }
                    $skus[] = $item->getSku();
                }

                $productCollection = $this->productCollectionFactory->create()
                    ->addAttributeToSelect(['label'])
                    ->addFieldToFilter('sku', ['in' => array_unique($skus)]);

                $hasLabel = false;
                foreach ($productCollection as $product) {
                    if ($product->getData('label') == 1) {
                        $hasLabel = true;
                        break;
                    }
                }

                if (!$hasLabel) {
                    $this->messageManager->addNoticeMessage(__('No label-eligible products found for order #%1.', $order->getIncrementId()));
                    continue;
                }

                $this->labelGenerator->generateLabels($orderId, $mpdf);
                $anyLabelsGenerated = true;

                if ($index < $orderCount - 1) {
                    // $mpdf->AddPage(); 
                }
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('No label-eligible products found for order #%1', $orderId));
            }
        }

        if (!$anyLabelsGenerated) {
            $this->messageManager->addErrorMessage(__('No labels were generated.'));
            return $this->_redirect('sales/order/index');
        }

        $fileName = 'mass-order-labels-' . time() . '.pdf';
        $pdfContent = $mpdf->Output('', 'S');

        return $this->fileFactory->create(
            $fileName,
            $pdfContent,
            \Magento\Framework\App\Filesystem\DirectoryList::TMP,
            'application/pdf'
        );
    }
}