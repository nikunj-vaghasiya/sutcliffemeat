<?php

namespace Digital\Deliverydays\Controller\Adminhtml\deliverydays;

use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Index extends \Magento\Backend\App\Action
{
    /**
     * @var PageFactory
     */
    protected $resultPagee;
    protected $resultPageFactory;

    /**
     * @param Context $context
     * @param PageFactory $resultPageFactory
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }

    /**
     * Index action
     *
     * @return void
     */
    public function execute()
    {
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Digital_Deliverydays::deliverydays');
        $resultPage->addBreadcrumb(__('Digital'), __('Digital'));
        $resultPage->addBreadcrumb(__('Manage Delivery Days'), __('Manage Delivery Days'));
        $resultPage->getConfig()->getTitle()->prepend(__('Manage Delivery Days'));

        return $resultPage;
    }
}
