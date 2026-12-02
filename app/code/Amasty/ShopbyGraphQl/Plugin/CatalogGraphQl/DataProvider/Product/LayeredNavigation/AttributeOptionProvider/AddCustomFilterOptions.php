<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Improved Layered Navigation GraphQl for Magento 2 (System)
 */

namespace Amasty\ShopbyGraphQl\Plugin\CatalogGraphQl\DataProvider\Product\LayeredNavigation\AttributeOptionProvider;

use Amasty\ShopbyGraphQl\Model\Attribute\Options\OptionsProvider;
use Magento\CatalogGraphQl\DataProvider\Product\LayeredNavigation\AttributeOptionProvider;

class AddCustomFilterOptions
{
    /**
     * @var OptionsProvider
     */
    private $optionsProvider;

    public function __construct(OptionsProvider $optionsProvider)
    {
        $this->optionsProvider = $optionsProvider;
    }

    /**
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function afterGetOptions(
        AttributeOptionProvider $subject,
        array $options,
        array $optionIds,
        ?int $storeId,
        array $attributeCodes = []
    ): array {
        if ($selectedAttributeCodes = array_intersect(
            $this->optionsProvider->getAvailableFilterCodes(),
            $attributeCodes
        )) {
            foreach ($selectedAttributeCodes as $attributeCode) {
                $options[$attributeCode] = [
                    'attribute_id' => null,
                    'attribute_code' => $attributeCode,
                    'attribute_type' => 'select',
                    'attribute_label' => null,
                    'position' => 0,
                    'is_filterable' => 1,
                    'options' => []
                ];
            }
        }

        return $options;
    }
}
