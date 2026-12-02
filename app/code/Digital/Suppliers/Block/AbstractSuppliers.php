<?php
namespace Digital\Suppliers\Block;

use Digital\Suppliers\Model\ResourceModel\Suppliers\CollectionFactory as SuppliersCollectionFactory;
use Magento\Framework\View\Element\Template as Template;

abstract class AbstractSuppliers extends Template
{
    /**
     * @var SuppliersCollectionFactory
     */
    protected $suppliersCollectionFactory;

    /**
     * @var Collection
     */
    protected $suppliersCollection;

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
        \Digital\Base\Helper\Data $baseHelper,
        \Digital\Suppliers\Helper\Data $suppliersHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->suppliersCollectionFactory = $suppliersCollectionFactory;
        $this->baseHelper = $baseHelper;
        $this->suppliersHelper = $suppliersHelper;
    }

    /**
     * Get suppliers collection
     *
     * @return boolean|Collection
     */
    public function getSuppliersCollection()
    {

        if ($this->suppliersCollection === null) {
            $suppliersCollection = $this->suppliersCollectionFactory->create();
            $suppliersCollection->addActiveStatusFilter();
            // $suppliersCollection->addStoreFilter($this->baseHelper->getStoreId());
            //$suppliersCollection->setOrder('sort_order, suppliers_id', "ASC DESC");
            //$suppliersCollection->getSelect()->limit($this->suppliersHelper->getSuppliersCollectionLimit());
            $this->suppliersCollection = $suppliersCollection;
        }


        return $this->suppliersCollection;
    }

   /*
    protected function _toHtml()
    {
        if ($this->getSuppliersCollection() && $this->getSuppliersCollection()->getSize() > 0) {
            return parent::_toHtml();
        }

        return '';
    } */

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
}
