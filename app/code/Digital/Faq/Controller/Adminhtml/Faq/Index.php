<?php
namespace Digital\Faq\Controller\Adminhtml\Faq;

use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Index extends Faq
{
    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * Constructor
     *
     * @param Context $context
     * @param PageFactory $resultPageFactory
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory
    ) {
        $this->resultPageFactory = $resultPageFactory;
        parent::__construct($context);
    }

    /**
     * Index action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Digital_Faq::menu');
        $resultPage->addBreadcrumb(__('FAQs'), __('FAQs'));
        $resultPage->addBreadcrumb(__('Manage FAQs'), __('Manage FAQs'));
        $resultPage->getConfig()->getTitle()->prepend(__("Manage FAQs"));
        return $resultPage;
    }
}
