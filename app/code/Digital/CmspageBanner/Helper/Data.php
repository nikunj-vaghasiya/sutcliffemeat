<?php
namespace Digital\CmspageBanner\Helper;

use Magento\Store\Model\ScopeInterface;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    /* @codingStandardsIgnoreStart */
    protected $customerSession;
    protected $storeManager;
    protected $_regionFactory;
    protected $_filesystem;
    protected $_imageFactory;
    /* @codingStandardsIgnoreEnd */

    /**
     * Construct
     *
     * @param \Magento\Framework\App\Helper\Context $context
     * @param \Magento\Store\Model\StoreManagerInterface $storeManager
     */
    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Store\Model\StoreManagerInterface $storeManager
    ) {
        $this->storeManager = $storeManager;
        parent::__construct($context);
    }

    /**
     * Get config
     *
     * @param string $type
     * @param string $store
     */
    public function getConfig($type, $store = null)
    {
        return $this->scopeConfig->getValue($type, ScopeInterface::SCOPE_STORE, $store);
    }

    /**
     * Get mediaurl
     */
    public function getMediaurl()
    {
        return $this->storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
    }

    /**
     * Get headerbanner
     */
    public function getHeaderBanner()
    {
        $store = null;
        $defaultBanner = $this->getConfig("digitalconfig/cms_page/defaultbanner", $store);
        if ($defaultBanner) {
            return $this->getMediaurl() . "wysiwyg/cms/" . $defaultBanner;
        }
        return null;
    }
}
