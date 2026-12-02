<?php
namespace Digital\CustomReport\Controller\Adminhtml\Ordereditem;

use Magento\Framework\App\ResponseInterface;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Response\Http\FileFactory;
use Magento\Framework\App\ObjectManager;
use Magento\Ui\Component\MassAction\Filter;
use Psr\Log\LoggerInterface;
use Magento\Framework\Filesystem\DriverInterface;

class ExportOrdereditemCsv extends \Magento\Backend\App\Action
{
    protected $fileFactory;
    private $filter;
    protected $directoryList;
    private $logger;
    protected $uploaderFactory;
    protected $_locationFactory;
    protected $helperCustomreport;
    protected $resultPageFactory;
    protected $_file;
    protected $order;
    protected $resultJsonFactry;
    protected $objectManager;
    protected $directory;
    protected $helper_customreport;
    protected $_cacheTypeList;
    protected $_cacheFrontendPool;
    protected $timezoneInterface;
    protected $driver;
    protected $resultJsonFactory;

    public function __construct(
        Context $context,
        \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory,
        \Magento\Framework\View\Result\PageFactory $resultPageFactory,
        \Magento\Framework\App\Response\Http\FileFactory $fileFactory,
        \Magento\Framework\ObjectManagerInterface $objectmanager,
        Filter $filter = null,
        \Magento\Framework\App\Filesystem\DirectoryList $directoryList,
        LoggerInterface $logger = null,
        \Magento\Framework\Filesystem $filesystem,
        \Digital\CustomReport\Model\ResourceModel\Bakery\Order\Collection $locationFactory,
        \Digital\CustomReport\Helper\Data $helperCustomreport,
        \Magento\Framework\Filesystem\Driver\File $file,
        \Magento\Framework\App\Cache\TypeListInterface $cacheTypeList,
        \Magento\Framework\App\Cache\Frontend\Pool $cacheFrontendPool,
        \Magento\Framework\Stdlib\DateTime\TimezoneInterface $timezoneInterface,
        \Magento\Sales\Api\Data\OrderInterface $order,
        DriverInterface $driver
    ) {
        parent::__construct($context);
        $this->resultJsonFactory = $resultJsonFactory;
        $this->resultPageFactory = $resultPageFactory;
        $this->fileFactory = $fileFactory;
        $this->filter = $filter ?: ObjectManager::getInstance()->get(Filter::class);
        $this->logger = $logger ?: ObjectManager::getInstance()->get(LoggerInterface::class);
        $this->objectManager = $objectmanager;
        $this->_locationFactory = $locationFactory;
        $this->directoryList = $directoryList;
        $this->directory = $filesystem->getDirectoryWrite(DirectoryList::VAR_DIR);
        $this->helper_customreport = $helperCustomreport;
        $this->_file = $file;
        $this->_cacheTypeList = $cacheTypeList;
        $this->_cacheFrontendPool = $cacheFrontendPool;
        $this->timezoneInterface = $timezoneInterface;
        $this->order = $order;
        $this->driver = $driver;
    }

    public function execute()
    {
        $data =  $this->getColumnHeader() . PHP_EOL;
        $post = $this->getRequest()->getPostValue();
        $layout = $this->_view->getLayout();
        $blockObj= $layout->createBlock(\Digital\CustomReport\Block\Orders::class);
        
        $date_from = $post['date_from'];
        $date_to = $post['date_to'];
        $postcode = $post['postcode'];
        $shippingDescription = $post['shippingDescription'];
        
        $_orderCollections = [];
        $_orderCollections = $blockObj->getOrderCollection()->addFieldToFilter('status', ['nin' => ['canceled','pending_payment']]); //// nin   canceled,pending_payment
        
        if ($date_from) {
            $date_from_convert = $this->timezoneInterface->date($date_from)->format('Y-m-d 00:00:00');
            $time_from = new \DateTime($date_from_convert);
            $time_from->sub(new \DateInterval('PT11H'));
            $stamp_from = $time_from->format('Y-m-d H:i:00');
            $_orderCollections->addFieldToFilter('created_at', ['gteq' => $stamp_from]);
        }
        if ($date_to) {
            $date_to_convert = $this->timezoneInterface->date($date_to)->format('Y-m-d 23:59:59');
            $time_to = new \DateTime($date_to_convert);
            $time_to->sub(new \DateInterval('PT11H'));
            $stamp_to = $time_to->format('Y-m-d H:i:00');
            $_orderCollections->addFieldToFilter('created_at', ['lteq' => $stamp_to]);
        }

        if ($postcode) {
            $shippingAddressCollection = $this->objectManager
                ->create(\Magento\Sales\Model\ResourceModel\Order\Address\Collection::class)
                ->addFieldToFilter('address_type', 'shipping')
                ->addFieldToFilter('postcode', ['like' => '%' . $postcode . '%']);

            $orderIds = $shippingAddressCollection->getColumnValues('parent_id');

            if (!empty($orderIds)) {
                $_orderCollections->addFieldToFilter('entity_id', ['in' => $orderIds]);
            } else {
                $_orderCollections->addFieldToFilter('entity_id', ['eq' => 0]); // No results
            }
        }

        $filterDate = $post['shippingDescription'];
        $formattedFilterDate = '';

        if ($filterDate) {
            $date = \DateTime::createFromFormat('d/m/Y', $filterDate);

            if ($date) {
                $formattedFilterDate = $date->format('d-m-Y');
            }
        }

        if ($formattedFilterDate) {
            $matchingOrderIds = [];

            $checkCollection = clone $_orderCollections;

            foreach ($checkCollection as $order) {
                $desc = $order->getShippingDescription();
                if (strpos($desc, $formattedFilterDate) !== false) {
                    $matchingOrderIds[] = $order->getId();
                }
            }

            if (!empty($matchingOrderIds)) {
                $_orderCollections->addFieldToFilter('entity_id', ['in' => $matchingOrderIds]);
            } else {
                $_orderCollections->addFieldToFilter('entity_id', ['eq' => 0]); // No matches
            }
        }
                
        $_orderCollections->setOrder('created_at', 'desc');
        $datarow = [];
                $productData = [];
                foreach ($_orderCollections->getData() as $single_order) {
                    $_orderId = $single_order['entity_id'];
                    $myOrder = $this->objectManager->create('Magento\Sales\Model\Order')->load($_orderId);
                    $shippingData = $myOrder->getShippingDescription();
                    $deliveryTime = $myOrder->getDeliveryShippingDate();
                    $shipping_description = $myOrder->getShippingDescription();
                    $items = $myOrder->getItemsCollection();
                    $productData =  [];
                    /* Invoice Item collection*/
                    $order_inv_status = '';
                    if ($myOrder->hasInvoices()) {
                        $invIncrementIDs = [];
                        foreach ($myOrder->getInvoiceCollection() as $inv) {
                            $items = $inv->getItemsCollection();
                            $order_inv_status = 1;
                        }
                    }
                    /* End Invoice Item collection */
                    foreach ($items as $itemId => $item) {
                        $productType = $item->getProductType();
                        $parentItemId = $item->getParentItemId();
                        if (in_array($productType, ['configurable', 'bundle']) && !$parentItemId) {
                            continue;
                        }
                        if ($order_inv_status) {
                            $itemorderqty = round($item->getQty());
                        } else {
                            if ($item->getQtyToInvoice()!=0) {
                                $itemorderqty = $item->getQtyToInvoice();
                            } else {
                                $itemorderqty = round($item->getQtyOrdered());
                            }
                        }
                        $product_code = $item->getSku();
                        $product_name = str_replace(',', '-', $item->getName());
                        $datarow[] = [trim($product_name), trim($product_code), trim($itemorderqty)];
                         //$data .= utf8_decode($item->getName()).','.$product_code.','.$itemorderqty. PHP_EOL;
                    }
                }

                /*sort data based on product code*/
                usort($datarow, function($a, $b) {
                    return strnatcasecmp($a['1'], $b['1']);
                });
                foreach ($datarow as $val) {
                    if (isset($productData[$val[0].':-'.$val[1]])) {
                        $productData[$val[0].':-'.$val[1]] += $val[2];
                    } else {
                        $productData[$val[0].':-'.$val[1]] = $val[2];
                    }
                }
                foreach ($productData as $k => $v) {
                    $both_val = explode(':-', $k ?? '');
                    $data .= $both_val[1].','.$both_val[0].','.$v;
                    $data .= "\n";
                }

        $name = time();

        $csvfilename = 'order_items_'.$name.'.csv';

        // Directory Remove and Create
        $subdirectory = 'reportexportcsv/';
        $directoryCrete = $this->helper_customreport->ExportDirectoryRemoveCreate($subdirectory);
        
        // End Directory Remove and Create
        $filePath = $directoryCrete . $csvfilename;
        $fileHandle = $this->driver->fileOpen($filePath, 'w+');
        if (!$fileHandle) {
         throw new \Exception("Unable to open file!");
        }
        $this->driver->fileWrite($fileHandle, $data);
        $this->driver->fileClose($fileHandle);

        $mediaUrl = $this->helper_customreport->getExportedCsvLocation().$subdirectory;
        $response = ['downloadUrl' => $mediaUrl.$csvfilename];
        $result = $this->resultJsonFactory->create();
        $result->setData($response);
        return $result;
    }

    public function getColumnHeader()
    {
        $headers = "Product Code,Item Name, Qty";
        return $headers;
    }

    protected function _isAllowed()
    {
        if ($this->_request->getParam('namespace')) {
            try {
                $component = $this->filter->getComponent();
                $dataProviderConfig = $component->getContext()
                    ->getDataProvider()
                    ->getConfigData();

                if (isset($dataProviderConfig['aclResource'])) {
                    return $this->_authorization->isAllowed(
                        $dataProviderConfig['aclResource']
                    );
                }
            } catch (\Throwable $exception) {
                $this->logger->critical($exception);
                return false;
            }
        }
        return true;
    }
}
