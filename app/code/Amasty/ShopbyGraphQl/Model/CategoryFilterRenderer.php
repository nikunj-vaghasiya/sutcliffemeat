<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Improved Layered Navigation GraphQl for Magento 2 (System)
 */

namespace Amasty\ShopbyGraphQl\Model;

use Amasty\Shopby\Model\Layer\Filter\Category;
use Amasty\Shopby\Model\Layer\Filter\Category\FacetProvider;
use Magento\CatalogGraphQl\DataProvider\Category\Query\CategoryAttributeQuery;
use Magento\CatalogGraphQl\DataProvider\CategoryAttributesMapper;
use Magento\CatalogGraphQl\DataProvider\Product\LayeredNavigation\Formatter\LayerFormatter;
use Magento\CatalogGraphQl\DataProvider\Product\LayeredNavigation\RootCategoryProvider;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\GraphQl\Query\Uid;

class CategoryFilterRenderer
{
    /**
     * @var Uid
     */
    private $uidEncoder;

    /**
     * @var FacetProvider
     */
    private $facetProvider;

    /**
     * @var RootCategoryProvider
     */
    private $rootCategoryProvider;

    /**
     * @var CategoryAttributesMapper
     */
    private $attributesMapper;

    /**
     * @var ResourceConnection
     */
    private $resourceConnection;

    /**
     * @var CategoryAttributeQuery
     */
    private $categoryAttributeQuery;

    /**
     * @var LayerFormatter
     */
    private $layerFormatter;

    public function __construct(
        Uid $uidEncoder,
        FacetProvider $facetProvider,
        RootCategoryProvider $rootCategoryProvider,
        CategoryAttributesMapper $attributesMapper,
        ResourceConnection $resourceConnection,
        CategoryAttributeQuery $categoryAttributeQuery,
        LayerFormatter $layerFormatter
    ) {
        $this->uidEncoder = $uidEncoder;
        $this->facetProvider = $facetProvider;
        $this->rootCategoryProvider = $rootCategoryProvider;
        $this->attributesMapper = $attributesMapper;
        $this->resourceConnection = $resourceConnection;
        $this->categoryAttributeQuery = $categoryAttributeQuery;
        $this->layerFormatter = $layerFormatter;
    }
    public function render(Category $filter, int $storeId): array
    {
        $facedData = $this->facetProvider->getFacetedData($filter);
        $categoryIds = \array_diff(array_keys($facedData), [$this->rootCategoryProvider->getRootCategory($storeId)]);
        $categoryLabels = \array_column(
            $this->attributesMapper->getAttributesValues(
                $this->resourceConnection->getConnection()->fetchAll(
                    $this->categoryAttributeQuery->getQuery($categoryIds, ['name'], $storeId)
                )
            ),
            'name',
            'entity_id'
        );

        if (!$categoryLabels) {
            return [];
        }

        $result = $this->layerFormatter->buildLayer('Category', \count($categoryIds), 'category_uid');

        foreach ($categoryIds as $categoryId) {
            $result['options'][] = $this->layerFormatter->buildItem(
                $categoryLabels[$categoryId] ?? $categoryId,
                $this->uidEncoder->encode((string)$categoryId),
                $facedData[$categoryId]['count']
            );
        }

        return [$result];
    }
}
