<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Improved Layered Navigation GraphQl for Magento 2 (System)
 */

namespace Amasty\ShopbyGraphQl\Model\Resolver;

use Amasty\Shopby\Model\Layer\FilterList;
use Amasty\ShopbyGraphQl\Model\CategoryFilterRenderer;
use Amasty\ShopbyGraphQl\Model\FilterRenderer;
use Magento\Catalog\Model\Layer;
use Magento\Catalog\Model\Layer\Resolver;
use Magento\Framework\App\Request\Http;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use Magento\Framework\GraphQl\Query\Resolver\ContextInterface;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Query\Uid;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;

class GetSearchFilters implements ResolverInterface
{
    /**
     * @var Http
     */
    private $request;

    /**
     * @var Uid
     */
    private $uidEncoder;

    /**
     * @var FilterList
     */
    private $filterList;

    /**
     * @var Resolver
     */
    private $layerResolver;

    /**
     * @var FilterRenderer
     */
    private $filterRenderer;

    /**
     * @var CategoryFilterRenderer
     */
    private $categoryFilterRenderer;

    public function __construct(
        Http $request,
        Uid $uidEncoder,
        FilterList $filterList,
        Resolver $layerResolver,
        FilterRenderer $filterRenderer,
        CategoryFilterRenderer $categoryFilterRenderer
    ) {
        $this->request = $request;
        $this->uidEncoder = $uidEncoder;
        $this->filterList = $filterList;
        $this->layerResolver = $layerResolver;
        $this->filterRenderer = $filterRenderer;
        $this->categoryFilterRenderer = $categoryFilterRenderer;
    }

    /**
     * @param Field $field
     * @param ContextInterface $context
     * @param ResolveInfo $info
     * @param array|null $value
     * @param array|null $args
     * @return array
     */
    public function resolve(Field $field, $context, ResolveInfo $info, array $value = null, array $args = null)
    {
        if (empty($args['input']['search'])) {
            throw new GraphQlInputException(__('Required parameter "%1" is missing', 'search'));
        }

        $storeId = (int)$context->getExtensionAttributes()->getStore()->getStoreId();

        $this->request->setParam('q', $args['input']['search']);

        if (!empty($args['input']['applied_filters'])) {
            foreach ($args['input']['applied_filters'] as $appliedFilter) {
                if ($appliedFilter['key'] === 'price') {
                    $appliedFilter['value'] = str_replace("_", "-", $appliedFilter['value']);
                }
                if ($appliedFilter['key'] === 'category_uid') {
                    $appliedFilter['key'] = 'id';
                    $appliedFilter['value'] = (string)$this->uidEncoder->decode($appliedFilter['value']);
                }
                $this->request->setParam($appliedFilter['key'], $appliedFilter['value']);
            }
        }

        return ['filters' => $this->getFilters($storeId)];
    }

    private function getFilters(int $storeId): array
    {
        $result = [];
        $categoryResult = [];
        $amFilters = $this->filterList->getFilters($this->getCatalogLayer());
        foreach ($amFilters as $filter) {
            $itemsCount = $filter->getItemsCount();
            if (!$itemsCount) {
                continue;
            }
            if ($filter->getRequestVar() === 'cat') {
                $categoryResult = $this->categoryFilterRenderer->render($filter, $storeId);
                continue;
            }

            $this->filterRenderer->render($result, $filter, $storeId);
        }

        return array_merge($result, $categoryResult);
    }

    private function getCatalogLayer(): Layer
    {
        $this->layerResolver->create(Resolver::CATALOG_LAYER_SEARCH);
        $catalogLayer = $this->layerResolver->get();

        $catalogLayer->getCurrentCategory();
        $catalogLayer->getState();
        $catalogLayer->getStateKey();

        return $catalogLayer;
    }
}
