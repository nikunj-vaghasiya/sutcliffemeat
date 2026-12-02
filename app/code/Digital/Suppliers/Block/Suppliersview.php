<?php
namespace Digital\Suppliers\Block;

use Digital\Suppliers\Model\ResourceModel\Suppliers\CollectionFactory as SuppliersCollectionFactory;
use Digital\Suppliers\Model\SuppliersFactory;
use Magento\Framework\View\Element\Template as Template;

class Suppliersview extends Template
{
    /**
     * @var SuppliersCollectionFactory
     */
    protected $suppliersCollectionFactory = null;

    /**
     * @var Collection
     */
    protected $suppliersCollection;
    protected $templateProcessor;

    /**
     * AbstractSlider constructor.
     *
     * @param Template\Context        $context
     * @param SuppliersCollectionFactory  $suppliersCollectionFactory
     * @param Basehelper              $baseHelper
     * @param Suppliershelper         $suppliersHelper
     * @param array                   $data
     */
    public function __construct(
        Template\Context $context,
        SuppliersCollectionFactory $suppliersCollectionFactory,
        SuppliersFactory $suppliersFactory,
        \Digital\Base\Helper\Data $baseHelper,
        \Digital\Suppliers\Helper\Data $suppliersHelper,
        \Magento\Widget\Model\Template\Filter $templateProcessor,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->suppliersCollectionFactory = $suppliersCollectionFactory;
        $this->suppliersFactory = $suppliersFactory;
        $this->baseHelper = $baseHelper;
        $this->suppliersHelper = $suppliersHelper;
        $this->templateProcessor = $templateProcessor;
    }

    protected function _prepareLayout() {
        $data = $this->getSuppliers();

        $this->pageConfig->getTitle()->set(__($data->getSeoTitle()));
        $this->pageConfig->setDescription(__($data->getSeoDescription()));
        $this->pageConfig->setKeywords(__($data->getSeoKeyword()));
        $this->getLayout()->getBlock('page.main.title')->setPageTitle($data->getName());
        
        return parent::_prepareLayout();
    }

    public function getSuppliers()
    {
        $id = $this->getRequest()->getParam("id");
        $collection = $this->suppliersFactory->create()->load($id);
        
        return $collection;
    }

    /**
     * Get suppliers collection
     *
     * @return boolean|Collection
     */
    public function getSuppliersCollection()
    {
        $viewCollection = $this->suppliersCollectionFactory ->create();
        $viewCollection->addFieldToSelect('*')->addFieldToFilter("suppliers_id", $this->getSuppliersId());
        return $viewCollection;
    }

    /**
     * Get Suppliers ID
     *
     * @return int
     */
    public function getSuppliersId()
    {
        return $this->getRequest()->getParam('id');
    }

    /**
     * To Html
     *
     * @return string
     */
    public function getBaseHelper()
    {
        return $this->baseHelper;
    }

    /**
     * To Html
     *
     * @return string
     */
    public function getSuppliersHelper()
    {
        return $this->suppliersHelper;
    }

    public function filterOutputHtml($string) 
    {
        return $this->templateProcessor->filter($string);
    }
}
