<?php

namespace Digital\Deliverydays\Block;

class Deliverydays extends \Magento\Framework\View\Element\Template
{
    protected $_deliverydays;
    protected $_deliverydaysHelper;
    protected function _prepareLayout()
    {
        parent::_prepareLayout();
        /* $this->pageConfig->getTitle()->set(__('What Our Client Says')); */

        if ($this->getDeliverydays()) {
            $pager = $this->getLayout()->createBlock(
                \Magento\Theme\Block\Html\Pager::class,
                'fme.news.pager'
            )->setAvailableLimit($this->getAvailableLimit())->setShowPerPage(true)->setCollection(
                $this->getDeliverydays()
            );
            $this->setChild('pager', $pager);
            $this->getDeliverydays()->load();
        }
        return $this;
    }

    public function __construct(
        \Magento\Catalog\Block\Product\Context $context,
        \Digital\Deliverydays\Model\Deliverydays $deliverydays,
        \Digital\Deliverydays\Helper\Data $deliverydaysHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->_deliverydays = $deliverydays;
        $this->_deliverydaysHelper = $deliverydaysHelper;
    }

    /*check module is enabled or not for frontend*/
    public function isEnabled()
    {
        return $this->_deliverydaysHelper->isEnabled();
    }

    /*get collection with pagination filter data*/
    public function getDeliverydays()
    {
        $page=($this->getRequest()->getParam('p'))? $this->getRequest()->getParam('p') : 1;
        $pageSize=($this->getRequest()->getParam('limit'))?
        $this->getRequest()->getParam('limit') : $this->getDefaultPageSize();
        $deliverydaysCollection = $this->_deliverydays->getCollection();
        $deliverydaysCollection->addFieldToFilter('status', \Digital\Deliverydays\Model\Status::STATUS_ENABLED);
        $deliverydaysCollection->setOrder('main_table.sortorder', 'ASC')
        ->setOrder('deliverydays_id', 'DESC');
        $deliverydaysCollection->setCurPage($page);
        $deliverydaysCollection->setPageSize($pageSize);
        return $deliverydaysCollection;
    }

    public function getHomeDeliverydays()
    {
        $deliverydaysCollection = $this->_deliverydays->getCollection();
        $deliverydaysCollection->addFieldToFilter('status', \Digital\Deliverydays\Model\Status::STATUS_ENABLED);
        $deliverydaysCollection->setOrder('main_table.sortorder', 'ASC')
        ->setOrder('deliverydays_id', 'DESC');
        $deliverydaysCollection->getSelect()->limit(10);
        return $deliverydaysCollection;
    }

    /*This is use for check how many records are save in db*/

    public function getAllDeliverydayCount()
    {
        $deliverydaysCollection = $this->_deliverydays->getCollection();
        $deliverydaysCollection->addFieldToSelect('*')
                                ->addFieldToFilter('status', \Digital\Deliverydays\Model\Status::STATUS_ENABLED)
                                ->setOrder('main_table.sortorder', 'ASC')
                                ->setOrder('deliverydays_id', 'DESC');
        return count($deliverydaysCollection);
    }

    /* show per page recors in frontend*/
    public function getDefaultPageSize()
    {
        return $this->_deliverydaysHelper->getPerPageRecords();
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
        $allCount = $this->getAllDeliverydayCount();
        $defaultCount = $this->getDefaultPageSize();
        if ($allCount > $defaultCount) {
            return $this->getChildHtml('pager');
        }
    }
}
