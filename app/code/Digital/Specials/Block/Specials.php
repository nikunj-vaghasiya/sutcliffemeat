<?php

namespace Digital\Specials\Block;

class Specials extends \Magento\Framework\View\Element\Template
{
    protected $_specials;
    protected $_specialsHelper;
    protected function _prepareLayout()
    {
        parent::_prepareLayout();
        /* $this->pageConfig->getTitle()->set(__('Specials')); */

        if ($this->getSpecials()) {
            $this->getSpecials()->load();
        }
        return $this;
    }

    public function __construct(
        \Magento\Catalog\Block\Product\Context $context,
        \Digital\Specials\Model\Specials $specials,
        \Digital\Specials\Helper\Data $specialsHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->_specials = $specials;
        $this->_specialsHelper = $specialsHelper;
    }

    /*check module is enabled or not for frontend*/
    public function isEnabled()
    {
        return $this->_specialsHelper->isEnabled();
    }

    /*get collection with pagination filter data*/
    public function getSpecials()
    {
        $page=($this->getRequest()->getParam('p'))? $this->getRequest()->getParam('p') : 1;
        $pageSize=100;
        $specialsCollection = $this->_specials->getCollection();
        $specialsCollection->addFieldToFilter('status', \Digital\Specials\Model\Status::STATUS_ENABLED);
        $specialsCollection->setOrder('main_table.sortorder', 'ASC')
        ->setOrder('specials_id', 'DESC');
        $specialsCollection->setCurPage($page);
        $specialsCollection->setPageSize($pageSize);
        return $specialsCollection;
    }

    public function getHomeSpecials()
    {
        $specialsCollection = $this->_specials->getCollection();
        $specialsCollection->addFieldToFilter('status', \Digital\Specials\Model\Status::STATUS_ENABLED);
        $specialsCollection->setOrder('main_table.sortorder', 'ASC')
        ->setOrder('specials_id', 'DESC');
        $specialsCollection->getSelect()->limit(100);
        return $specialsCollection;
    }

    /*This is use for check how many records are save in db*/

    public function getAllSpecialsCount()
    {
        $specialsCollection = $this->_specials->getCollection();
        $specialsCollection->addFieldToSelect('*')
                                ->addFieldToFilter('status', \Digital\Specials\Model\Status::STATUS_ENABLED)
                                ->setOrder('main_table.sortorder', 'ASC')
                                ->setOrder('specials_id', 'DESC');
        return count($specialsCollection);
    }

    /* show per page recors in frontend*/
    public function getDefaultPageSize()
    {
        return $this->_specialsHelper->getPerPageRecords();
    }

    /*make toolbar limiter here*/
    public function getAvailableLimit()
    {
        $perPageRecords = $this->getDefaultPageSize();
        return [
            $perPageRecords => $perPageRecords,
            $perPageRecords+$perPageRecords => $perPageRecords+$perPageRecords,
            $perPageRecords+($perPageRecords*2) =>$perPageRecords+($perPageRecords*2),
            $perPageRecords+($perPageRecords*3) =>$perPageRecords+($perPageRecords*3)
        ];
    }

    public function getPagerHtml()
    {
        $allCount = $this->getAllSpecialsCount();
        $defaultCount = $this->getDefaultPageSize();
        if ($allCount > $defaultCount) {
            return $this->getChildHtml('pager');
        }
    }
}
