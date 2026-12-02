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



namespace Mirasvit\SearchAutocomplete\Setup\Patch\Data;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Config\Storage\WriterInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

class ConfigMove implements DataPatchInterface
{
    private $moduleDataSetup;
    private $scopeConfig;
    private $configWriter;

    private $appearance = [
        'layout',
        'display_filters',
        'pagination',
        'css'
    ];

    private $product = [
        'show_price',
        'price_fetch_strategy',
        'show_image',
        'show_rating',
        'show_description',
        'show_sku',
        'show_cart',
        'ajax_cart',
        'show_stock_status'
    ];

    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param WriterInterface $configWriter
     */
    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        ScopeConfigInterface $scopeConfig,
        WriterInterface $configWriter
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->scopeConfig     = $scopeConfig;
        $this->configWriter    = $configWriter;
    }

    public function apply()
    {
        $this->moduleDataSetup->getConnection()->startSetup();
        foreach ($this->appearance as $appearance) {
            $currentValue = (string)$this->scopeConfig->getValue('searchautocomplete/general/appearance/' . $appearance);
            $this->configWriter->save('searchautocomplete/appearance/' . $appearance, $currentValue);
        }

        foreach ($this->product as $product) {
            $currentValue = (int)$this->scopeConfig->getValue('searchautocomplete/general/product/' . $product);

            if ($product == 'price_fetch_strategy') {
                $currentValue = (string)$this->scopeConfig->getValue('searchautocomplete/general/product/' . $product);
            }

            $this->configWriter->save('searchautocomplete/product/' . $product, $currentValue);
        }

        $this->moduleDataSetup->getConnection()->endSetup();
    }

    public static function getDependencies()
    {
        return [];
    }

    public function getAliases()
    {
        return [];
    }

    public static function getVersion()
    {
        return '1.0.0';
    }
}
