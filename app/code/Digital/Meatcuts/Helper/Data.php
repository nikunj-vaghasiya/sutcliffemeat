<?php
namespace Digital\Meatcuts\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\StoreManagerInterface;

class Data extends AbstractHelper
{
    const CONFIG_PATH_IS_ENABLE = "meatcuts_section/general/enable";

    const CONFIG_PATH_MAIN_BANNER = "meatcuts_section/general/main_banner";

    const CONFIG_PATH_MAIN_BANNER_TITLE = "meatcuts_section/general/main_banner_title";
    const CONFIG_PATH_MAIN_BANNER_DESCRIPTION = "meatcuts_section/general/main_banner_description";
    const CONFIG_PATH_MAIN_PAGE_META_TITLE = "meatcuts_section/general/main_page_meta_title";
    const CONFIG_PATH_MAIN_PAGE_META_DESCRIPTION = "meatcuts_section/general/main_page_meta_description";

    protected $storeManager;

    protected $scopeConfig;

    protected $_filterProvider;

    /**
     * @param Context $context
     * @param EncryptorInterface $encryptor
     */
    public function __construct(
        Context $context,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        StoreManagerInterface $storeManager,
        \Magento\Cms\Model\Template\FilterProvider $filterProvider
    )
    {
        parent::__construct($context);
        $this->scopeConfig = $scopeConfig;
        $this->storeManager = $storeManager;
        $this->_filterProvider = $filterProvider;
    }

    /*
     * @return bool
     */
    public function isEnabled($scope = ScopeConfigInterface::SCOPE_TYPE_DEFAULT)
    {
        return $this->scopeConfig->isSetFlag(
            self::CONFIG_PATH_IS_ENABLE,
            $scope
        );
    }

    public function getConfig($config_path) {
        $storeScope = \Magento\Store\Model\ScopeInterface::SCOPE_STORE;
        return $this->scopeConfig->getValue($config_path, $storeScope);
    }

    public function getBaseMediaUrl()
    {
        return $this->storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
    }

    public function getMeatcutsCategoryImage($imageName) {
        if ($imageName != "") {
            $imageUrl = $this->getBaseMediaUrl() . 'meatcuts/category/image/'. $imageName;
            return $imageUrl;
        }
        return false;
    }

    public function getMeatcutsCutsImage($imageName) {
        if ($imageName != "") {
            $imageUrl = $this->getBaseMediaUrl() . 'meatcuts/cuts/image/'. $imageName;
            return $imageUrl;
        }
        return false;
    }

    public function getMeatcutsTipsImage($imageName) {
        if ($imageName != "") {
            $imageUrl = $this->getBaseMediaUrl() . 'meatcuts/cookingtips/image/'. $imageName;
            return $imageUrl;
        }
        return false;
    }

    public function getMainBanner() {
        return $this->getBaseMediaUrl().'wysiwyg/enquiry/'.$this->scopeConfig->getValue(self::CONFIG_PATH_MAIN_BANNER, \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }

    public function getMainBannerTitle() {
        return $this->scopeConfig->getValue(self::CONFIG_PATH_MAIN_BANNER_TITLE, \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }
    
    public function getMainBannerDescription() {
        return $this->scopeConfig->getValue(self::CONFIG_PATH_MAIN_BANNER_DESCRIPTION, \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }

    public function getMainPageMetaTitle() {
        return $this->scopeConfig->getValue(self::CONFIG_PATH_MAIN_PAGE_META_TITLE, \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }

    public function getMainPageMetaDescription() {
        return $this->scopeConfig->getValue(self::CONFIG_PATH_MAIN_PAGE_META_DESCRIPTION, \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }

    public function getFilterHtmlContent($html)
    {
        return $this->_filterProvider->getPageFilter()->filter($html);
    }
}