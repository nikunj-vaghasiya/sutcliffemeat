<?php
namespace Digital\Feedback\Controller\Adminhtml\Index;

use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Index extends \Magento\Backend\App\Action
{

    /**
     * @var PageFactory
     */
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
     * Check the permission to run it
     *
     * @return bool
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Digital_Feedback::manage');
    }

    /**
     * Contactus List action
     *
     * @return void
     */

    public function execute()
    {
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */

        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu(
            'Digital_Feedback::manage'
        )->addBreadcrumb(
            __('Feedback'),
            __('Feedback')
        )->addBreadcrumb(
            __('Manage Feedback'),
            __('Manage Feedback')
        );

        $resultPage->getConfig()->getTitle()->prepend(__('Feedback Enquiries'));
        return $resultPage;
    }
}
