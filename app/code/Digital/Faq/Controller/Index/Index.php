<?php
namespace Digital\Faq\Controller\Index;

use Digital\Faq\Helper\Data;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\View\Result\PageFactory;
use Magento\Theme\Block\Html\Title as HtmlTitle;

class Index extends \Magento\Framework\App\Action\Action
{
    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * @var Data
     */
    protected $helper;

    /**
     * Index constructor.
     *
     * @param Context $context
     * @param Data $helper
     * @param PageFactory $resultPageFactory
     * @param \Magento\Framework\Controller\Result\RedirectFactory $resultRedirectFactory
     */
    public function __construct(
        Context $context,
        Data $helper,
        PageFactory $resultPageFactory,
        \Magento\Framework\Controller\Result\RedirectFactory $resultRedirectFactory
    ) {
        $this->helper = $helper;
        $this->resultPageFactory = $resultPageFactory;
        $this->resultRedirectFactory = $resultRedirectFactory;
        parent::__construct($context);
    }

    /**
     * Execute view action
     *
     * @return ResultInterface
     */
    public function execute()
    {
        if (!$this->helper->getConfig('faqtab/general/enable')) {
            $resultRedirect = $this->resultRedirectFactory->create();
            $resultRedirect->setPath('noroute');
            return $resultRedirect;
        }

        $resultPage = $this->resultPageFactory->create();
        $pageConfig = $resultPage->getConfig();
        if ($this->helper->getConfig('faqtab/general/enable')) {
            $pageMainTitle = $resultPage->getLayout()->getBlock('page.main.title');
            $pageTitle = $this->helper->getConfig('faqtab/general/page_title');

            $pageConfig = ($this->helper->getConfig('faqtab/design/showsidebar') == 1)
            ? $pageConfig->setPageLayout('2columns-left')
            : $pageConfig->setPageLayout('1column');

            if ($pageMainTitle && $pageMainTitle instanceof HtmlTitle) {
                $pageMainTitle->setPageTitle($pageTitle);
            }

            if ($this->helper->getConfig('faqtab/seo/meta_title')) {
                $metaTitleConfig = $this->helper->getConfig('faqtab/seo/meta_title');
            } elseif ($pageTitle) {
                $metaTitleConfig = $pageTitle;
            } else {
                $metaTitleConfig = "FAQ";
            }

            $metaKeywordsConfig = $this->helper->getConfig('faqtab/seo/meta_keywords');
            $metaDescriptionConfig = $this->helper->getConfig('faqtab/seo/meta_description');

            $resultPage->getConfig()->getTitle()->set($metaTitleConfig);
            $resultPage->getConfig()->setDescription($metaDescriptionConfig);
            $resultPage->getConfig()->setKeywords($metaKeywordsConfig);
        }
        return $resultPage;
    }
}
