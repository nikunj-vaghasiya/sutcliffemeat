<?php

namespace Digital\Careerprocess\Block;

use Magento\Framework\ObjectManagerInterface;

class Careerprocess extends \Magento\Framework\View\Element\Template
{
    protected $_filterProvider;
    protected function _prepareLayout()
    {
        return parent::_prepareLayout();
    }
    protected $careercollection;
    protected $helper;
    public function __construct(
        \Magento\Cms\Model\Template\FilterProvider $filterProvider,
        \Magento\Catalog\Block\Product\Context $context,
        \Digital\Careerprocess\Model\CareerprocessFactory $careercollection,
        ObjectManagerInterface $objectManager,
        \Digital\Careerprocess\Helper\Data $helper,
        array $data = []) {
        parent::__construct($context, $data);
        $this->careercollection = $careercollection;
        $this->objectManager = $objectManager;
        $this->_filterProvider = $filterProvider;
        $this->helper = $helper;
    }

    public function getCareerProcess($processFilter)
    {
        $CareerProcessCollection = $this->careercollection->create()->getCollection();
        $CareerProcessCollection->addfieldtofilter('display_on', array('eq' => $processFilter));
        $CareerProcessCollection->addfieldtofilter('status', array('eq' => 1));
        $CareerProcessCollection->setOrder('sort_order', 'ASC');
        return $CareerProcessCollection;
    }

    public function getCmsFilterContent($value = '')
    {
        $html = ($value != '') ? $this->_filterProvider->getPageFilter()->filter($value) : '';
        return $html;
    }
}
