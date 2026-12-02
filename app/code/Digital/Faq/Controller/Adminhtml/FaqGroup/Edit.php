<?php
namespace Digital\Faq\Controller\Adminhtml\FaqGroup;

use Digital\Faq\Model\FaqGroupRepository;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Edit extends FaqGroup
{
    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * @var FaqGroupRepository
     */
    protected $faqGroupRepository;

    protected $_coreRegistry;

    /**
     * Index constructor.
     *
     * @param Context $context
     * @param PageFactory $resultPageFactory
     * @param FaqGroupRepository $faqGroupRepository
     * @param \Magento\Framework\Registry $registry
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        FaqGroupRepository $faqGroupRepository,
        \Magento\Framework\Registry $registry
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->faqGroupRepository = $faqGroupRepository;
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
        $resultPage->setActiveMenu('Digital_Faq::menu')
            ->addBreadcrumb(__('Manage Group'), __('Manage Group'));
        return $resultPage;
    }

    /**
     * Edit Data.
     **/
    public function execute()
    {
        // 1. Get ID and create model
        $id = $this->getRequest()->getParam('faqgroup_id');
        $model = $this->_objectManager->create(\Digital\Faq\Model\FaqGroup::class);

        // 2. Initial checking
        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addError(__('This faqgroup no longer exists.'));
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
        $this->_coreRegistry->register('faqgroup', $model);

        // 5. Build edit form
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->initAction();
        $resultPage->addBreadcrumb(
            $id ? __('Edit Group') : __('New Group'),
            $id ? __('Edit Group') : __('New Group')
        );
        $this->_view->getPage()->getConfig()->getTitle()
            ->prepend($model->getId() ? $model->getGroupname() : __('New Group'));
        /*@codingStandardsIgnoreStart*/
        $this->_view->renderLayout();
        /*@codingStandardsIgnoreEnd*/
    }
}
