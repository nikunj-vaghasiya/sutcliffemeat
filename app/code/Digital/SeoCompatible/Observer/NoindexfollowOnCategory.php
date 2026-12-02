<?php

namespace Digital\SeoCompatible\Observer;
use Magento\Framework\Event\ObserverInterface;

class NoindexfollowOnCategory implements ObserverInterface
{
    protected $request;

    protected $layoutFactory;

    public function __construct(
    \Magento\Framework\App\Request\Http $request,
    \Magento\Framework\View\Page\Config $layoutFactory
    ) {
        $this->request = $request;
        $this->layoutFactory = $layoutFactory;
    }

    public function execute(\Magento\Framework\Event\Observer $observer) {

    $fullActionName = $observer->getFullActionName();

        if ($fullActionName == "catalog_category_view" && $this->request->getParam('product_list_order')
        && !is_null($this->request->getParam('product_list_order')) || $this->request->getParam('product_list_limit')
        && !is_null($this->request->getParam('product_list_limit'))){
          $this->layoutFactory->setRobots('NOINDEX,NOFOLLOW');
        }
    }
}