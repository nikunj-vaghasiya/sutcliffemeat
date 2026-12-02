<?php

declare(strict_types=1);

namespace Digital\SeoCompatible\Helper;

use Magento\Cms\Model\Page;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\App\Request\Http;

class Canonical extends AbstractHelper
{
    /**
     * @var Page
     */
    protected $cmsPage;

    protected $http;

    protected $blogHelper;

    protected $_storeManager;

    /**
     * Canonical constructor.
     * @param Context $context
     * @param Page    $cmsPage
     */
    public function __construct(
        Context $context,
        Page $cmsPage,
        Http $http,
        \Mageplaza\Blog\Helper\Data $blogHelper,
        \Magento\Store\Model\StoreManagerInterface $storeManager
    ) {
        $this->cmsPage = $cmsPage;
        $this->http = $http;
        $this->blogHelper = $blogHelper;
        $this->_storeManager = $storeManager;
        parent::__construct($context);
    }

    /**
     * This method is used in XML layout.
     * @return string
     */
    public function getCanonicalForAllCmsPages(): string
    {
        
        if($this->scopeConfig->getValue('catalog/seo/cms_canonical_tag')){
            $websiteId = $this->_storeManager->getStore()->getWebsiteId();    
            if ($this->cmsPage->getId() && !in_array($this->cmsPage->getIdentifier(), ['home'])) {
                return $this->createLink(
                    $this->scopeConfig->getValue('web/secure/base_url',\Magento\Store\Model\ScopeInterface::SCOPE_WEBSITE,$websiteId) . $this->cmsPage->getIdentifier()."/"
                );
            } elseif($this->cmsPage->getId() && $this->cmsPage->getIdentifier() == 'home') {
                return $this->createLink(
                    $this->scopeConfig->getValue('web/secure/base_url',\Magento\Store\Model\ScopeInterface::SCOPE_WEBSITE,$websiteId)
                );
            }
        }

        return '';
    }

    public function getCanonicalForCustomModules(): string
    {
        $websiteId = $this->_storeManager->getStore()->getWebsiteId();
        if(in_array($this->http->getModuleName(),['mediaa'])) {
            return $this->createLink(
                $this->scopeConfig->getValue('web/secure/base_url',\Magento\Store\Model\ScopeInterface::SCOPE_WEBSITE,$websiteId) . $this->http->getFrontName()."/"."video/"
            );
        } elseif ($this->http->getFullActionName() == 'recipes_index_index') {
            $url = (string)$this->http->getUri();
            if(substr($url , -1) != '/'){
                $url .= '/';
            }
            return $this->createLink($url);
        } elseif ($this->http->getFullActionName() == 'recipes_view_index') {
            $url = (string)$this->http->getUri();
            if(substr($url , -1) != '/'){
                $url .= '/';
            }
            return $this->createLink($url);
        } elseif ($this->http->getFullActionName() == 'amlocator_index_index') {
            $url = (string)$this->http->getUri();
            if(substr($url , -1) != '/'){
                $url .= '/';
            }
            return $this->createLink($url);
        } elseif ($this->http->getFullActionName() == 'meatcuts_index_view') {
            $url = (string)$this->http->getUri();
            if(substr($url , -1) != '/'){
                $url .= '/';
            }
            return $this->createLink($url);
        } elseif ($this->http->getFullActionName() == 'meatcuts_index_index') {
            $url = (string)$this->http->getUri();
            if(substr($url , -1) != '/'){
                $url .= '/';
            }
            return $this->createLink($url);
        } elseif ($this->http->getFullActionName() == 'meatcuts_cuts_view') {
            $url = (string)$this->http->getUri();
            if(substr($url , -1) != '/'){
                $url .= '/';
            }
            return $this->createLink($url);
        } elseif ($this->http->getFullActionName() == 'suppliers_index_index') {
            $url = (string)$this->http->getUri();
            if(substr($url , -1) != '/'){
                $url .= '/';
            }
            return $this->createLink($url);
        } elseif ($this->http->getFullActionName() == 'suppliers_view_index') {
            $url = (string)$this->http->getUri();
            if(substr($url , -1) != '/'){
                $url .= '/';
            }
            return $this->createLink($url);
        } elseif ($this->http->getFullActionName() == 'careers_index_index') {
            $url = (string)$this->http->getUri();
            if(substr($url , -1) != '/'){
                $url .= '/';
            }
            return $this->createLink($url);
        } elseif ($this->http->getFullActionName() == 'faq_index_index') {
            $url = (string)$this->http->getUri();
            if(substr($url , -1) != '/'){
                $url .= '/';
            }
            return $this->createLink($url);
        } elseif ($this->http->getFullActionName() == 'mpblog_post_index') {
            return $this->createLink(
                $this->getBlogUrl()
            );
        } elseif ($this->http->getFullActionName() == 'mpblog_category_view') {
            return $this->createLink(
                $this->getBlogUrl(true,\Mageplaza\Blog\Helper\Data::TYPE_CATEGORY)
            );
        } elseif ($this->http->getFullActionName() == 'mpblog_tag_view') {
            return $this->createLink(
                $this->getBlogUrl(true,\Mageplaza\Blog\Helper\Data::TYPE_TAG)
            ); 
        }    
        return '';
    }

    /**
     * @param $url
     * @return string
     */
    protected function createLink($url): string
    {
        return '<link rel="canonical" href="' . $url . '" />';
    }

    public function getBlogUrl($isCategoryPage = false, $type = null): string
    {   
        if($isCategoryPage) {
            $catId = $this->http->getParam('id',false);
            if($catId) {
                $category = $this->blogHelper->getObjectByParam($catId,null,$type);
                if($category 
                    && $category->getId()
                    && $category->getUrlKey()
                ) {
                       return $this->blogHelper->getBlogUrl($category->getUrlKey(),$type);
                } else {
                    return '';
                }
            }
        }

        return $this->blogHelper->getBlogUrl();
    }

}