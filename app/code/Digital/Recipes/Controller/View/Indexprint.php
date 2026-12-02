<?php
namespace Digital\Recipes\Controller\View;

use Digital\Recipes\Helper\Data;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Indexprint extends Action
{
    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    protected $recipesModel;

    protected $helper;

    /**
     * Construct Classes
     *
     * @param Context $context
     * @param \Digital\Recipes\Model\Recipes $recipesModel
     * @param PageFactory $resultPageFactory
     * @param Data $helper
     */
    public function __construct(
        Context $context,
        \Digital\Recipes\Model\Recipes $recipesModel,
        PageFactory $resultPageFactory,
        Data $helper
    ) {
        parent::__construct($context);
        $this->recipesModel = $recipesModel;
        $this->resultPageFactory = $resultPageFactory;
        $this->helper = $helper;
    }

    /**
     * Execute Function
     */
    public function execute()
    {
        if (!$this->helper->isEnabled()) {
            $this->_redirect('noRoute');
            return;
        } else {

        $recipesId = $this->getRequest()->getParam('id');
        $recipes = $this->recipesModel->load($recipesId);
        $pageFactory = $this->resultPageFactory->create();
        $pageConfig = $pageFactory->getConfig();
        
        /*$pageFactory->getConfig()->getTitle()->set($recipes->getTitle());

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
            'recipes',
            [
                'label' => __('Recipes'),
                'title' => __('Recipes'),
                'link' => $this->_url->getUrl('recipes'),
            ]
        );
        $breadcrumbs->addCrumb(
            'recipesview',
            [
                'label' => $recipes->getTitle(),
                'title' => $recipes->getTitle(),
            ]
        );*/
        return $pageFactory;

        }
    }
}
