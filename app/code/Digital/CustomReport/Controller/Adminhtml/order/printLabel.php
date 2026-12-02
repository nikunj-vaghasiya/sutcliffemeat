<?php
namespace Digital\CustomReport\Controller\Adminhtml\Order;

use Magento\Backend\App\Action;
use Magento\Framework\Controller\ResultFactory;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Framework\App\Response\Http\FileFactory;
use Mpdf\Mpdf;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Framework\UrlInterface;
use Digital\CustomReport\Block\Adminhtml\LabelGenerator;


class PrintLabel extends Action
{
    const ADMIN_RESOURCE = 'Digital_CustomReport::bakeryreport';

    protected $orderRepository;
    protected $fileFactory;
    protected $productRepository;
    protected $productCollectionFactory;
    protected $urlBuilder;
    protected $labelGenerator;

    public function __construct(
        Action\Context $context,
        OrderRepositoryInterface $orderRepository,
        FileFactory $fileFactory,
        ProductRepositoryInterface $productRepository,
        ProductCollectionFactory $productCollectionFactory,
        UrlInterface $urlBuilder,
        LabelGenerator $labelGenerator
    ) {
        parent::__construct($context);
        $this->orderRepository = $orderRepository;
        $this->fileFactory = $fileFactory;
        $this->productRepository = $productRepository;
        $this->productCollectionFactory = $productCollectionFactory;
        $this->urlBuilder = $urlBuilder;
        $this->labelGenerator = $labelGenerator;
    }

    public function execute()
    {
        $orderId = $this->getRequest()->getParam('order_id');

        if (!$orderId) {
            $this->messageManager->addErrorMessage(__('Order ID is missing.'));
            return $this->_redirect('sales/order/index');
        }

        try {
            $order = $this->orderRepository->get($orderId);
        } catch (\Magento\Framework\Exception\NoSuchEntityException $e) {
            $this->messageManager->addErrorMessage(__('Order not found.'));
            return $this->_redirect('sales/order/index');
        }

        $skus = [];

        $excludedStatuses = ['canceled', 'pending_payment', 'closed', 'complete'];
        if (in_array($order->getStatus(), $excludedStatuses)) {
            $this->messageManager->addErrorMessage(
                __('Labels cannot be generated for orders with status "%1".', $order->getStatus())
            );
            return $this->_redirect('sales/order/index');
        }
        foreach ($order->getAllItems() as $item) {
            if (in_array($item->getProductType(), ['configurable', 'bundle']) && !$item->getParentItemId()) {
                continue;
            }
            $skus[] = $item->getSku();
        }
        $skus = array_unique($skus);

        $productCollection = $this->productCollectionFactory->create()
            ->addAttributeToSelect(['label', 'name', 'sku', 'no_of_days', 'storage', 'ingredients', 'label_image'])
            ->addFieldToFilter('sku', ['in' => $skus]);

        $productsBySku = [];
        foreach ($productCollection as $product) {
            if ($product->getData('label') == 1) {
                $productsBySku[$product->getSku()] = $product;
            }
        }

        // echo '<pre>';
        // print_r($productsBySku);die;

        if (empty($productsBySku)) {
            $this->messageManager->addErrorMessage(__('No label-eligible products found for order #%1, so no labels were generated.', $order->getIncrementId()));
            return $this->_redirect('sales/order/index');
        }

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => [100, 60],  
            'orientation' => 'L',   
            'margin_top' => 0,      
            'margin_bottom' => 0,   
            'margin_left' => 0,     
            'margin_right' => 0     
        ]);

        try {
            $this->labelGenerator->generateLabels($orderId, $mpdf);
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(__('Label generation failed for this order.'));
            return $this->_redirect('sales/order/index');
        }

        $fileName = 'order-labels-' . $order->getIncrementId() . '.pdf';
        $pdfContent = $mpdf->Output('', 'S'); 

        return $this->fileFactory->create(
            $fileName,
            $pdfContent,
            \Magento\Framework\App\Filesystem\DirectoryList::TMP,
            'application/pdf'
        );
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed(self::ADMIN_RESOURCE);
    }
}
