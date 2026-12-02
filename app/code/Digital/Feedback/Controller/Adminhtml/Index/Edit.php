<?php
namespace Digital\Feedback\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;

class Edit extends \Magento\Backend\App\Action
{

    /**
     * Edit Form Data
     *
     * @var \Magento\Framework\Registry
     */
    protected $_coreRegistry = null;

    /**
     * @var \Magento\Framework\View\Result\PageFactory
     */

    protected $resultPageFactory;

    /**
     * @param Action\Context $context
     * @param \Magento\Framework\View\Result\PageFactory $resultPageFactory
     * @param \Magento\Framework\Registry $registry
     */

    public function __construct(
        Action\Context $context,
        \Magento\Framework\View\Result\PageFactory $resultPageFactory,
        \Magento\Framework\Registry $registry
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->_coreRegistry = $registry;
        parent::__construct($context);
    }

    /**
     * Allow Saving to Users
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Digital_Feedback::manage');
    }

    /**
     * Init actions
     *
     * @return $this
     */

    protected function _initAction()
    {

        // load layout, set active menu and breadcrumbs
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
        return $resultPage;
    }

    /**
     * Edit CMS page
     *
     * @return void
     */

    public function execute()
    {
        // 1. Get ID and create model
        $id = $this->getRequest()->getParam('feedback_id');
        $model = $this->_objectManager->create(\Digital\Feedback\Model\Feedback::class);
        // 2. Initial checking
        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addError(__('This feedback no longer exists.'));
                /** \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
                $resultRedirect = $this->resultRedirectFactory->create();
                return $resultRedirect->setPath('*/*/');
            }
        }
        // 3. Set entered data if was error when we do save
        $data = $this->_objectManager->get(\Magento\Backend\Model\Session::class)->getFormData(true);
        if (!empty($data)) {
            $model->setData($data);
        }
        // 4. Register model to use later in blocks
        $this->_coreRegistry->register('feedback', $model);
        // 5. Build edit form
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->_initAction();
        $resultPage->addBreadcrumb(
            $id ? __('Edit Feedback') : __('New Feedback'),
            $id ? __('Edit Feedback') : __('New Feedback')
        );

        $resultPage->getConfig()->getTitle()->prepend(__('Manage Feedback Enquiry'));
        $resultPage->getConfig()->getTitle()->prepend($id ? __('View Feedback Enquiry') : __('Manage Feedback'));
        return $resultPage;
    }
}
