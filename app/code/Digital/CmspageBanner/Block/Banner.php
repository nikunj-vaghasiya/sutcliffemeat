<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Digital\CmspageBanner\Block;

class Banner extends \Magento\Framework\View\Element\Template
{
    /* @codingStandardsIgnoreStart */
    protected $_page;

    protected $_storeManager;
    /* @codingStandardsIgnoreEnd */
    /**
     * Construct
     *
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param \Magento\Cms\Model\Page $page
     * @param \Magento\Store\Model\StoreManagerInterface $storeManager
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Cms\Model\Page $page,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        array $data = []
    ) {
        $this->_page = $page;
        $this->_storeManager = $storeManager;
        parent::__construct(
            $context,
            $data
        );
    }

    /**
     * Get banner
     */
    public function getBanner()
    {
        return $this->_page->getBanner();
    }

    /**
     * Get title
     */
    public function getTitle()
    {
        return $this->_page->getTitle();
    }

    /**
     * Get bannerpath
     */
    public function getBannerPath()
    {
        $currentStore = $this->_storeManager->getStore();
        $media_url = $currentStore->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
        $banner = $media_url . "cms/banner/tmp/" . $this->getBanner();
        return $banner;
    }

    /**
     * Get page
     */
    public function getPage()
    {
        return $this->_page;
    }
}
