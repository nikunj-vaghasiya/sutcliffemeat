<?php

namespace Digital\Deliveryzones\Block;

use Magento\Checkout\Model\Cart;

class Deliveryzones extends \Magento\Framework\View\Element\Template
{
    protected $_deliveryzones;
    protected $_deliveryzonesHelper;
    protected $cart;
    protected function _prepareLayout()
    {
        parent::_prepareLayout();
        /* $this->pageConfig->getTitle()->set(__('What Our Client Says')); */

        if ($this->getDeliveryzones()) {
            $pager = $this->getLayout()->createBlock(
                \Magento\Theme\Block\Html\Pager::class,
                'fme.news.pager'
            )->setAvailableLimit($this->getAvailableLimit())->setShowPerPage(true)->setCollection(
                $this->getDeliveryzones()
            );
            $this->setChild('pager', $pager);
            $this->getDeliveryzones()->load();
        }
        return $this;
    }

    public function __construct(
        \Magento\Catalog\Block\Product\Context $context,
        \Digital\Deliveryzones\Model\Deliveryzones $deliveryzones,
        \Digital\Deliveryzones\Helper\Data $deliveryzonesHelper,
        Cart $cart,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->_deliveryzones = $deliveryzones;
        $this->_deliveryzonesHelper = $deliveryzonesHelper;
        $this->cart = $cart;
    }

    /*check module is enabled or not for frontend*/
    public function isEnabled()
    {
        return $this->_deliveryzonesHelper->isEnabled();
    }

    /*get collection with pagination filter data*/
    public function getDeliveryzones()
    {
        $page=($this->getRequest()->getParam('p'))? $this->getRequest()->getParam('p') : 1;
        $pageSize=($this->getRequest()->getParam('limit'))?
        $this->getRequest()->getParam('limit') : $this->getDefaultPageSize();
        $deliveryzonesCollection = $this->_deliveryzones->getCollection();
        $deliveryzonesCollection->addFieldToFilter('status', \Digital\Deliveryzones\Model\Status::STATUS_ENABLED);
        $deliveryzonesCollection->setOrder('deliveryzones_id', 'DESC');
        $deliveryzonesCollection->setCurPage($page);
        $deliveryzonesCollection->setPageSize($pageSize);
        return $deliveryzonesCollection;
    }

    public function getHomeDeliveryzones()
    {
        $deliveryzonesCollection = $this->_deliveryzones->getCollection();
        $deliveryzonesCollection->addFieldToFilter('status', \Digital\Deliveryzones\Model\Status::STATUS_ENABLED);
        $deliveryzonesCollection->setOrder('deliveryzones_id', 'DESC');
        $deliveryzonesCollection->getSelect()->limit(10);
        return $deliveryzonesCollection;
    }

    /*This is use for check how many records are save in db*/

    public function getAllDeliveryzoneCount()
    {
        $deliveryzonesCollection = $this->_deliveryzones->getCollection();
        $deliveryzonesCollection->addFieldToSelect('*')
                                ->addFieldToFilter('status', \Digital\Deliveryzones\Model\Status::STATUS_ENABLED)
                                ->setOrder('main_table.sortorder', 'ASC')
                                ->setOrder('deliveryzones_id', 'DESC');
        return count($deliveryzonesCollection);
    }

    /* show per page recors in frontend*/
    public function getDefaultPageSize()
    {
        return $this->_deliveryzonesHelper->getPerPageRecords();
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
        $allCount = $this->getAllDeliveryzoneCount();
        $defaultCount = $this->getDefaultPageSize();
        if ($allCount > $defaultCount) {
            return $this->getChildHtml('pager');
        }
    }

    public function getLeadTimeMessageData()
    {
        $isLeadTimeProduct = 0;
        $bothLeadTimeProduct = 0;
        $bothPreOrder = 0;
        $isPreOrder = 0;
        $productLeadTime = 0;
        $productName = "";
        $preOrderProductNames = [];
        $config = [];
        $config['isLeadTimeProduct'] = $isLeadTimeProduct;
        $config['LeadTimeMsg'] = "";
        $config['isPreOrder'] = $isPreOrder;
        $config['LeadTimeMsg'] = "";
        $cartItemsAll = $this->cart->getQuote()->getAllVisibleItems();
        
        foreach ($cartItemsAll as $item) {
            if ($item->getProduct()->getLeadTime()) {
                $isLeadTimeProduct = 1;
                $attr = $item->getProduct()->getResource()->getAttribute('lead_time');
                $optionText = 0;
                if ($attr->usesSource()) {
                    $optionText = $attr->getSource()->getOptionText($item->getProduct()->getLeadTime());
                    $productLeadTimes[] = intval($optionText);
                    if ($optionText > $productLeadTime) {
                        $productLeadTime = $optionText;
                        $productName = $item->getName();
                    }
                }
            } else {
                $bothLeadTimeProduct = 1;
            }
            if ($item->getProduct()->getIsPreOrder()) {
                $isPreOrder = 1;
                $preOrderProductNames[] = $item->getName();
            } else {
                $bothPreOrder = 1;
            }
        }
        
        if ($isLeadTimeProduct == 1 && $bothLeadTimeProduct = 1) {
            $config['isLeadTimeProduct'] = $isLeadTimeProduct;
            $config['LeadTimeMsg'] = "<b>".$productName."</b> making time is <b>".$productLeadTime."</b> days. Delivery date reflects this making time. You can remove the item if received early";
        }

        if ($isPreOrder == 1 && $bothPreOrder == 1) {
            $config['isPreOrder'] = $isPreOrder;
            // $config['preOrderMsg'] = "<b>".implode(", ", $preOrderProductNames)."</b> in your cart. Because these products include a pre-order item, you need to place a separate order for the pre-order products.";
            $config['preOrderMsg'] = "<b>" . implode(", ", $preOrderProductNames) . "</b> in your cart. Since your cart includes a pre-order item, you’ll receive delivery dates specific to that pre-order.<br>If you’d like other items delivered sooner, please place them in a separate order.";
        }

        return $config;
    }
}
