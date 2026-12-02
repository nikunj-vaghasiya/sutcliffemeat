<?php

namespace Digital\CustomReport\Helper;

use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Request\DataPersistorInterface;
//use Magento\Framework\App\ObjectManager;
use Magento\Backend\Block\Template;
use Magento\Framework\Filesystem\DriverInterface;
use Magento\Framework\Filesystem\Glob;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    protected $httpFactory;
    protected $_storeManager;
    protected $customerSession;
    protected $formKey;
    protected $timezone;
    protected $_productloader;
    protected $_resource;
    protected $scopeConfig;
    protected $fieldsManagement;
    protected $_customerSession;
    protected $objectManager;
    protected $driver;

        public const XML_PATH_ENABLE = "salesreport/reportsgeneral/enabled";
        public const XML_PATH_BAKERYORDERREPORT_NAME = 'salesreport/reportsumitems/bakery_order_report';
        public const XML_PATH_ORDERITEMSREPORT_NAME = 'salesreport/reportsumitems/ordered_items_report';
        public const XML_PATH_ADDONSREPORT_NAME = 'salesreport/reportsumitems/add_ons_report';
        public const XML_PATH_EXCLUSIONREPORT_NAME = 'salesreport/reportexclusion/exclusions_report';
        public const XML_PATH_CUSTOMERBREADREPORT_NAME = 'salesreport/reportcustomerordered/customer_bread_report';
        public const XML_PATH_CUSTOMEREGGSREPORT_NAME  = 'salesreport/reportcustomerordered/customer_eggs_report';
        public const XML_PATH_COLDITEMLISTREPORT_NAME = 'salesreport/reportcustomerordered/cold_items_list';
        public const XML_PATH_ALLGROCERIESREPORT_NAME = 'salesreport/reportcustomerordered/all_groceries_report';
        public const XML_PATH_CUSTOMERLISTREPORT_NAME = 'salesreport/reportcustomerlists/box_labels_report';
        public const XML_PATH_ADDONSLABELREPORT_NAME  = 'salesreport/reportcustomerlists/addons_labels_report';
        public const XML_PATH_DELIVERYLISTREPORT_NAME = 'salesreport/reportcustomerlists/delivery_list_export';

    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Framework\Data\Form\FormKey $formKey,
        \Magento\Framework\HTTP\Adapter\FileTransferFactory $httpFactory,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Framework\ObjectManagerInterface $objectManager,
        \Magento\Framework\Stdlib\DateTime\TimezoneInterface $timezone,
        \Magento\Catalog\Model\ProductFactory $_productloader,
        \Magento\Framework\App\ResourceConnection $resource,
        DriverInterface $driver
    ) {
        $this->formKey = $formKey;
        $this->httpFactory = $httpFactory;
        $this->_storeManager = $storeManager;
        $this->_customerSession = $customerSession;
        $this->objectManager = $objectManager;
        $this->timezone = $timezone;
        $this->_productloader = $_productloader;
        $this->_resource = $resource;
        $this->driver = $driver;
        parent::__construct($context);
    }

    public function getFormKey()
    {
        return $this->formKey->getFormKey();
    }

    public function isEnabled()
    {
        $storeScope = \Magento\Store\Model\ScopeInterface::SCOPE_STORE;
        return $this->scopeConfig->isSetFlag(self::XML_PATH_ENABLE, $storeScope);
    }

    public function isCustomerLoggedIn()
    {
        return $this->_customerSession;
    }

    public function getBaseUrl()
    {
        //return 'Function Call successfully';
        $storeId = $this->_storeManager->getDefaultStoreView()->getStoreId();
        $url = $this->_storeManager->getStore($storeId)->getUrl();
        return $url;
    }

    public function gettodayDate()
    {
        return $date = $this->timezone->date()->format('Y-m-d'); // 2020-03-25
    }

    public function getLoadProduct($id)
    {
        return $this->_productloader->create()->load($id);
    }

    public function getStoreScope()
    {
        $storeScope = \Magento\Store\Model\ScopeInterface::SCOPE_STORE;
        return $storeScope;
    }

    public function getExportedCsvLocation()
    {
        $media_dir = $this->objectManager->get(\Magento\Store\Model\StoreManagerInterface::class)
        ->getStore()
        ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);

        //return $media_dir.'reportexportcsv/';
        return $media_dir;
    }
    public function getReportTypeName()
    {
        $storeScope = $this->getStoreScope();
           return [            
            'ordered_items_report' => $this->scopeConfig->getValue(self::XML_PATH_ORDERITEMSREPORT_NAME, $storeScope)
            ];
    }

    public function ExportDirectoryCreate()
    {

        $directory = $this->objectManager->get('\Magento\Framework\Filesystem\DirectoryList');
        $_csvpathDir  =  $directory->getRoot().'/pub/media/reportexportcsv/';
        if (!is_dir($_csvpathDir)) {
            mkdir($_csvpathDir, 0777, true);
        }
    }

    public function ExportDirectoryRemoveCreate($subdir)
    {
        $mediaDirectory = $this->objectManager->get('Magento\Framework\Filesystem')->getDirectoryRead(\Magento\Framework\App\Filesystem\DirectoryList::MEDIA);
        $mediaRootDir = $mediaDirectory->getAbsolutePath();
        $media = $mediaRootDir.$subdir;

        if (is_dir($media)) {
            $files = glob($media.'*');
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
        }
       
        if (!is_dir($media)) {
            mkdir($media, 0777, true);
        }
        return $media;
    }

    public function getOrderCommentdata($QuoteId)
    {
        /* $fields = $this->fieldsManagement->getByQuoteId($this->getOrder()->getQuoteId()); */

        $fields = $this->fieldsManagement->getByQuoteId($QuoteId);

        if ($fields->getComment()) {
            return $fields->getComment();
        }

        return '';
    }
}
