<?php
/**
 * Mirasvit
 *
 * This source file is subject to the Mirasvit Software License, which is available at https://mirasvit.com/license/.
 * Do not edit or add to this file if you wish to upgrade the to newer versions in the future.
 * If you wish to customize this module for your needs.
 * Please refer to http://www.magentocommerce.com for more information.
 *
 * @category  Mirasvit
 * @package   mirasvit/module-search-ultimate
 * @version   2.4.2
 * @copyright Copyright (C) 2025 Mirasvit (https://mirasvit.com/)
 */


declare(strict_types=1);

namespace Mirasvit\SearchAutocomplete\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Search\Model\ResourceModel\Query\CollectionFactory as QueryCollectionFactory;
use Magento\Customer\Model\Session;
use Magento\Store\Model\ScopeInterface;
use Mirasvit\Core\Service\SerializeService;

class ConfigProvider
{
    const LAYOUT_1_COLUMN  = '1column';
    const LAYOUT_2_COLUMNS = '2columns';
    const LAYOUT_IN_PAGE   = 'in-page';
    const DISABLE          = 'disable';
    const IN_SIDEBAR       = 'filters_sidebar';
    const ON_TOP           = 'filters_top';
    const BOTTOM           = 'bottom';
    const TOP_AND_BOTTOM   = 'top_and_bottom';

    const PRICE_FETCH_STRATEGY_SQL             = 'sql';
    const PRICE_FETCH_STRATEGY_MAGENTO_SHORT   = 'magento_short';
    const PRICE_FETCH_STRATEGY_MAGENTO_DEFAULT = 'magento_default';

    private $queryCollectionFactory;

    private $customerSession;

    private $scopeConfig;

    public function __construct(
        ScopeConfigInterface   $scopeConfig,
        Session $customerSession,
        QueryCollectionFactory $queryCollectionFactory
    ) {
        $this->scopeConfig            = $scopeConfig;
        $this->customerSession        = $customerSession;
        $this->queryCollectionFactory = $queryCollectionFactory;
    }

    public function isShowImage(): bool
    {
        $value = (bool)$this->scopeConfig->getValue('searchautocomplete/product/show_image');

        if (!$value) {
            $value = (bool)$this->scopeConfig->getValue('searchautocomplete/general/product/show_image');
        }

        return $value;
    }

    public function isShowRating(): bool
    {
        $value = (bool)$this->scopeConfig->getValue('searchautocomplete/product/show_rating');

        if (!$value) {
            $value = (bool)$this->scopeConfig->getValue('searchautocomplete/general/product/show_rating');
        }

        return $value;
    }

    public function isShowShortDescription(): bool
    {
        $value = (bool)$this->scopeConfig->getValue('searchautocomplete/product/show_description');

        if (!$value) {
            $value = (bool)$this->scopeConfig->getValue('searchautocomplete/general/product/show_description');
        }

        return $value;
    }

    public function isShowSku(): bool
    {
        $value = (bool)$this->scopeConfig->getValue('searchautocomplete/product/show_sku');

        if (!$value) {
            $value = (bool)$this->scopeConfig->getValue('searchautocomplete/general/product/show_sku');
        }

        return $value;
    }

    public function isShowCartButton(): bool
    {
        $value = (bool)$this->scopeConfig->getValue('searchautocomplete/product/show_cart');

        if (!$value) {
            $value = (bool)$this->scopeConfig->getValue('searchautocomplete/general/product/show_cart');
        }

        return $value;
    }

    public function isAjaxCartButton(): bool
    {
        $value = (bool)$this->scopeConfig->getValue('searchautocomplete/product/ajax_cart');

        if (!$value) {
            $value = (bool)$this->scopeConfig->getValue('searchautocomplete/general/product/ajax_cart');
        }

        return $value;
    }

    public function isShowStockStatus(): bool
    {
        $value = (bool)$this->scopeConfig->getValue('searchautocomplete/product/show_stock_status');

        if (!$value) {
            $value = (bool)$this->scopeConfig->getValue('searchautocomplete/general/product/show_stock_status');
        }

        return $value;
    }

    public function getShortDescriptionLen(): int
    {
        return 100;
    }

    public function isShowPrice(): bool
    {
        $value = (bool)$this->scopeConfig->getValue('searchautocomplete/product/show_price', ScopeInterface::SCOPE_STORE);

        if (!$value) {
            $value = (bool)$this->scopeConfig->getValue('searchautocomplete/general/product/show_price', ScopeInterface::SCOPE_STORE);
        }

        return $value;
    }

    public function getDelay(): int
    {
        return (int)$this->scopeConfig->getValue('searchautocomplete/general/delay');
    }

    public function isFastModeEnabled(): bool
    {
        return (bool)$this->scopeConfig->getValue('searchautocomplete/general/fast_mode');
    }

    public function getMinChars(): int
    {
        return (int)$this->scopeConfig->getValue('searchautocomplete/general/min_chars');
    }

    public function getCssStyles(): string
    {
        $value = (string)$this->scopeConfig->getValue('searchautocomplete/appearance/css');

        if (!$value) {
            $value = (string)$this->scopeConfig->getValue('searchautocomplete/general/appearance/css');
        }

        return $value;
    }

    public function getIndexOptionValue(string $code, string $option, ?string $default = null): ?string
    {
        $options = $this->getIndexOptions($code);

        if (isset($options[$option])) {
            return $options[$option];
        }

        return $default !== null ? $default : null;
    }

    public function getIndexOptions(string $code): array
    {
        if (isset($this->getIndexesConfig()[$code])) {
            return $this->getIndexesConfig()[$code];
        }

        return [];
    }

    public function getIndexesConfig(): array
    {
        $result = [];
        if ($this->scopeConfig->getValue('searchautocomplete/general/index') !== null) {
            $result = SerializeService::decode($this->scopeConfig->getValue('searchautocomplete/general/index'));
        }

        return $result;
    }

    public function isShowPopularSearches(): bool
    {
        return (bool)$this->scopeConfig->getValue('searchautocomplete/popular/enabled', ScopeInterface::SCOPE_STORE);
    }

    public function getPopularSearches(): array
    {
        $result = $this->getDefaultPopularSearches();

        if (!count($result)) {
            $ignored = $this->getIgnoredSearches();

            $collection = $this->queryCollectionFactory->create()
                ->setPopularQueryFilter()
                ->setPageSize(20);

            /** @var \Magento\Search\Model\Query $query */
            foreach ($collection as $query) {
                $text      = $query->getQueryText();
                $isIgnored = false;
                foreach ($ignored as $word) {
                    if (strpos(strtolower($text), $word) !== false) {
                        $isIgnored = true;
                        break;
                    }
                }

                if (!$isIgnored) {
                    $result[] = mb_strtolower($text);
                }
            }
        }

        $result = array_slice(array_unique($result), 0, $this->getPopularLimit());
        $result = array_map('ucfirst', $result);

        return $result;
    }

    public function getDefaultPopularSearches(): array
    {
        $result = (string)$this->scopeConfig->getValue('searchautocomplete/popular/default', ScopeInterface::SCOPE_STORE);
        $result = array_filter(array_map('trim', explode(',', $result)));

        return $result;
    }

    public function getIgnoredSearches(): array
    {
        $result = (string)$this->scopeConfig->getValue('searchautocomplete/popular/ignored', ScopeInterface::SCOPE_STORE);
        $result = array_filter(array_map('strtolower', array_map('trim', explode(',', $result))));

        return $result;
    }


    public function getPopularLimit(): int
    {
        return (int)$this->scopeConfig->getValue('searchautocomplete/popular/limit', ScopeInterface::SCOPE_STORE);
    }


    public function isTypeAheadEnabled(): bool
    {
        return (bool)$this->scopeConfig->getValue('searchautocomplete/general/type_ahead');
    }

    public function getAutocompleteLayout(): string
    {
        $value = (string)$this->scopeConfig->getValue('searchautocomplete/appearance/layout');

        if (!$value) {
            $value = (string)$this->scopeConfig->getValue('searchautocomplete/general/appearance/layout');
        }

        return $value;
    }

    public function getProductUrlSuffix(int $storeId): string
    {
        return (string)$this->scopeConfig->getValue(
            'catalog/seo/product_url_suffix',
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    public function getSearchEngine(): string
    {
        return (string)$this->scopeConfig->getValue('catalog/search/engine');
    }

    public function getLayeredNavigationPosition(): string
    {
        $value = (string)$this->scopeConfig->getValue('searchautocomplete/appearance/display_filters');

        if (!$value) {
            $value = (string)$this->scopeConfig->getValue('searchautocomplete/general/appearance/display_filters');
        }

        return $value;
    }

    public function getPaginationPosition(): string
    {
        $value = (string)$this->scopeConfig->getValue('searchautocomplete/appearance/pagination');

        if (!$value) {
            $value = (string)$this->scopeConfig->getValue('searchautocomplete/general/appearance/pagination');
        }

        return $value;
    }

    public function getProductsPerPage(): int
    {
        $limit = $this->scopeConfig->getValue('catalog/frontend/grid_per_page', ScopeInterface::SCOPE_STORE);
        if ($this->getAutocompleteLayout() == self::LAYOUT_IN_PAGE) {
            $limit = 30;
            if ($this->getPaginationPosition() != self::DISABLE) {
                $limit = $this->scopeConfig->getValue('catalog/frontend/grid_per_page', ScopeInterface::SCOPE_STORE);
            }
        }

        return (int)$limit;
    }

    public function getCustomerGroupId(): int
    {
        return (int)$this->customerSession->getCustomerGroupId();
    }

    public function showMisspellNoticeAutocomplete(): bool
    {
        return (bool)$this->scopeConfig->getValue('misspell/general/misspell_notice', ScopeInterface::SCOPE_STORE);
    }
}
