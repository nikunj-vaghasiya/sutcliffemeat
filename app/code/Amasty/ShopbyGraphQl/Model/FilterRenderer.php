<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Improved Layered Navigation GraphQl for Magento 2 (System)
 */

namespace Amasty\ShopbyGraphQl\Model;

use Magento\Catalog\Model\Layer\Filter\AbstractFilter;
use Magento\Directory\Model\PriceCurrency;
use Magento\Swatches\Helper\Data;

class FilterRenderer
{
    /**
     * @var Data
     */
    private $swatchesData;

    /**
     * @var PriceCurrency
     */
    private $priceCurrency;

    public function __construct(Data $swatchesData, PriceCurrency $priceCurrency)
    {
        $this->swatchesData = $swatchesData;
        $this->priceCurrency = $priceCurrency;
    }

    public function render(array &$result, AbstractFilter $filter, int $storeId): void
    {
        $attribute = $filter->getAttributeModel();
        $attributeCode = $attribute->getAttributeCode();
        $result[$attributeCode]['label'] = $attribute->getStoreLabel($storeId);
        $result[$attributeCode]['attribute_code'] = $attributeCode;
        foreach ($filter->getItems() as $filterOption) {
            if (is_array($filterOption)) {
                $filterOption = $filterOption[0];
            }

            $optionLabel = $optionTitle = $filterOption->getLabel();
            $optionValue = $filterOption->getValue();
            if ($attributeCode === 'price') {
                list($optionLabel, $optionValue) = $this->getPriceLabelValue($optionValue);
                $optionTitle = null;
            }

            $result[$attributeCode]['options'][$optionValue]['label'] = $optionLabel;
            $result[$attributeCode]['options'][$optionValue]['title'] = $optionTitle;
            $result[$attributeCode]['options'][$optionValue]['value'] = $optionValue;
            $result[$attributeCode]['options'][$optionValue]['count'] = $filterOption->getCount();
            $result[$attributeCode]['options'][$optionValue]['image']
                = $this->swatchesData->getSwatchesByOptionsId([$optionValue])[$optionValue]['value'] ?? '';
        }
    }

    private function getPriceLabelValue(string $optionValue): array
    {
        list($from, $to) = explode('-', $optionValue);
        $newLabel = $this->priceCurrency->convertAndRound($from)
            . '-'
            . $this->priceCurrency->convertAndRound($to);

        $optionValue = str_replace('-', '_', $newLabel);

        return [$newLabel, $optionValue];
    }
}
