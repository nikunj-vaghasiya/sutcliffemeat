<?php
namespace Digital\Suppliers\Controller\View;

use Digital\Suppliers\Helper\Data;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\Controller\ResultFactory;

class Index extends Action
{
    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    protected $suppliersModel;

    protected $helper;

    /**
     * Construct Classes
     *
     * @param Context $context
     * @param \Digital\Suppliers\Model\Suppliers $suppliersModel
     * @param PageFactory $resultPageFactory
     * @param Data $helper
     */
    public function __construct(
        Context $context,
        \Digital\Suppliers\Model\Suppliers $suppliersModel,
        PageFactory $resultPageFactory,
        Data $helper
    ) {
        parent::__construct($context);
        $this->suppliersModel = $suppliersModel;
        $this->resultPageFactory = $resultPageFactory;
        $this->helper = $helper;
    }

    /**
     * Execute Function
     */
    public function execute()
    {
        /*Check if module is disabled*/
        if (!$this->helper->isModuleEnabled()) {
            /*Redirect to 404 Not Found*/
            $resultForward = $this->resultFactory->create(ResultFactory::TYPE_FORWARD);
            $resultForward->setModule('cms')->setController('noroute')->forward('index');
            return $resultForward;
        }
        
        $suppliersId = $this->getRequest()->getParam('id');
        $suppliers = $this->suppliersModel->load($suppliersId);
        $pageFactory = $this->resultPageFactory->create();
        $pageConfig = $pageFactory->getConfig();
        
        /*$pageFactory->getConfig()->getTitle()->set($suppliers->getName());*/

        $breadcrumbs = $pageFactory->getLayout()->getBlock('breadcrumbs');
        $breadcrumbs->addCrumb(
            'home',
            [
                'label' => __('Home'),
                'title' => __('Home'),
                'link' => $this->_url->getUrl(''),
            ]
        );
        $breadcrumbs->addCrumb(
            'suppliers',
            [
                'label' => __('Suppliers'),
                'title' => __('Suppliers'),
                'link' => $this->_url->getUrl('suppliers'),
            ]
        );
        $breadcrumbs->addCrumb(
            'suppliersview',
            [
                'label' => $suppliers->getName(),
                'title' => $suppliers->getName(),
            ]
        );
        return $pageFactory;
    }
}
