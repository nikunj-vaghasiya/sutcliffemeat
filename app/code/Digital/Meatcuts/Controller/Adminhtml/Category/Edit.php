<?php
namespace Digital\Meatcuts\Controller\Adminhtml\Category;

use Digital\Meatcuts\Model\MeatcutsCategoryFactory;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
 
class Edit extends \Magento\Backend\App\Action
{
    protected $resultPageFactory;
    protected $meatcutsCategoryFactory;
    protected $_coreRegistry;
    
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        MeatcutsCategoryFactory $meatcutsCategoryFactory,
        \Magento\Framework\Registry $registry
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->meatcutsCategoryFactory = $meatcutsCategoryFactory;
        $this->_coreRegistry = $registry;
        parent::__construct($context);
    }

    /**
     * Init actions
     *
     * @return $this
     */
    protected function initAction()
    {
        // load layout, set active menu and breadcrumbs
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        /*$resultPage->setActiveMenu('Digital_Meatcuts::menu')
            ->addBreadcrumb(__('Manage Category'), __('Manage Category'));*/
        return $resultPage;
    }

    /**
     * @return \Magento\Backend\Model\View\Result\Page
     */
    public function execute()
    {
        // 1. Get ID and create model
        $id = $this->getRequest()->getParam('id');
        $model = $this->meatcutsCategoryFactory->create();

        // 2. Initial checking
        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addError(__('This category no longer exists.'));
                /** \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
                $resultRedirect = $this->resultRedirectFactory->create();
                return $resultRedirect->setPath('*/*/');
            }
        }

        // 3. Set entered data if was error when we do save
        $data = $this->_objectManager->get(\Magento\Backend\Model\Session::class)->getFormData(true);
        if (!empty($data)) {
            unset($data["image"]);
            $model->addData($data);
        }

        // 4. Register model to use later in blocks
        $this->_coreRegistry->register('current_category', $model);

        // 5. Build edit form
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->initAction();
        $resultPage->addBreadcrumb(
            $id ? __('Edit Category') : __('New Category'),
            $id ? __('Edit Category') : __('New Category')
        );
        $this->_view->getPage()->getConfig()->getTitle()->prepend(
            $model->getId() ? $model->getTitle() : __('New Category')
        );
        
        /*@codingStandardsIgnoreStart*/
        $this->_view->renderLayout();
        /*@codingStandardsIgnoreEnd*/
    }
}