<?php
namespace Digital\Specials\Helper;
 
class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    protected $_storeInterface;

    public const XML_PATH_ENABLED = 'digital_specials/general/enable';
    public const XML_PATH_PER_PAGE_RECORD = 'digital_specials/general/per_page';
    public const DEFAULT_RECORDS = 10;
    
    const XML_PATH_MAIN_BANNER = "digital_specials/general/main_banner";
    const XML_PATH_TOP_TITLE = "digital_specials/general/top_title";
    const XML_PATH_BOTTOM_SHORT_TEXT = "digital_specials/general/bottom_short";
    const XML_PATH_BOTTOM_LONG_TEXT = "digital_specials/general/bottom_long";

    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Store\Model\StoreManagerInterface $storeInterface
    ) {
        $this->_storeInterface = $storeInterface;
        parent::__construct($context);
    }

    public function isEnabled()
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }

    public function getPerPageRecords()
    {
        $recordPerPage = $this->scopeConfig->getValue(
            self::XML_PATH_PER_PAGE_RECORD,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
        if ($recordPerPage && $recordPerPage != 0) {
            return $recordPerPage;
        }
        return self::DEFAULT_RECORDS;
    }

    public function getMediaPath()
    {
        $mediaUrl = $this->_storeInterface
                         ->getStore()
                         ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);

        return $mediaUrl;
    }

    public function getMainBanner(){
        return $this->getMediaPath().'wysiwyg/enquiry/'.$this->scopeConfig->getValue(self::XML_PATH_MAIN_BANNER, \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }

    public function getTopTitle(){
        return $this->scopeConfig->getValue(self::XML_PATH_TOP_TITLE, \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }

    public function getBottomShortText(){
        return $this->scopeConfig->getValue(self::XML_PATH_BOTTOM_SHORT_TEXT, \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }

    public function getBottomLongText(){
        return $this->scopeConfig->getValue(self::XML_PATH_BOTTOM_LONG_TEXT, \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }
}
