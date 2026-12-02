<?php
namespace Digital\Competition\Controller\View;

use Digital\Competition\Helper\Data;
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

    protected $competitionModel;

    protected $helper;

    /**
     * Construct Classes
     *
     * @param Context $context
     * @param \Digital\Competition\Model\Competition $competitionModel
     * @param PageFactory $resultPageFactory
     * @param Data $helper
     */
    public function __construct(
        Context $context,
        \Digital\Competition\Model\Competition $competitionModel,
        PageFactory $resultPageFactory,
        Data $helper
    ) {
        parent::__construct($context);
        $this->competitionModel = $competitionModel;
        $this->resultPageFactory = $resultPageFactory;
        $this->helper = $helper;
    }

    /**
     * Execute Function
     */
    public function execute()
    {
        if ($this->helper->isModuleEnabled()) {
            $competitionId = $this->getRequest()->getParam('id');
            $competition = $this->competitionModel->load($competitionId);
            $pageFactory = $this->resultPageFactory->create();
            $pageConfig = $pageFactory->getConfig();
            
            $pageFactory->getConfig()->getTitle()->set($competition->getTitle());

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
                'competition',
                [
                    'label' => __('Competition'),
                    'title' => __('Competition'),
                    'link' => $this->_url->getUrl('competition'),
                ]
            );
            /*$breadcrumbs->addCrumb(
                'competitionview',
                [
                    'label' => $competition->getName(),
                    'title' => $competition->getName(),
                ]
            );*/
            return $pageFactory;
        } else {
            $resultForward = $this->resultFactory->create(ResultFactory::TYPE_FORWARD);
            $resultForward->setModule('cms')->setController('noroute')->forward('index');
            return $resultForward;
        }
        
    }
}
