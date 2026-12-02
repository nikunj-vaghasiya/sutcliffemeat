<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Improved Layered Navigation GraphQl for Magento 2 (System)
 */

namespace Amasty\ShopbyGraphQl\Model\Resolver;

use Amasty\Shopby\Model\Layer\FilterList;
use Amasty\ShopbyGraphQl\Model\FilterRenderer;
use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Catalog\Model\Layer;
use Magento\Catalog\Model\Layer\Resolver;
use Magento\Framework\App\Request\Http;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use Magento\Framework\GraphQl\Query\Resolver\ContextInterface;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Query\Uid;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;

class GetCategoryFilters implements ResolverInterface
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
     * @var CategoryRepositoryInterface
     */
    private $categoryRepository;

    public function __construct(
        Http $request,
        Uid $uidEncoder,
        FilterList $filterList,
        Resolver $layerResolver,
        FilterRenderer $filterRenderer,
        CategoryRepositoryInterface $categoryRepository
    ) {
        $this->request = $request;
        $this->uidEncoder = $uidEncoder;
        $this->filterList = $filterList;
        $this->layerResolver = $layerResolver;
        $this->filterRenderer = $filterRenderer;
        $this->categoryRepository = $categoryRepository;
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
        if (empty($args['input']['category_uid'])) {
            throw new GraphQlInputException(__('Required parameter "%1" is missing', 'category_uid'));
        }

        $storeId = (int)$context->getExtensionAttributes()->getStore()->getStoreId();

        $categoryId = (int)$this->uidEncoder->decode($args['input']['category_uid']);
        $this->request->setParam('id', (string)$categoryId);

        if (!empty($args['input']['applied_filters'])) {
            foreach ($args['input']['applied_filters'] as $appliedFilter) {
                if ($appliedFilter['key'] === 'price') {
                    $appliedFilter['value'] = str_replace("_", "-", $appliedFilter['value']);
                }
                $this->request->setParam($appliedFilter['key'], $appliedFilter['value']);
            }
        }

        return ['filters' => $this->getFilters($storeId, $categoryId)];
    }

    private function getFilters(int $storeId, int $categoryId): array
    {
        $result = [];
        $amFilters = $this->filterList->getFilters($this->getCatalogLayer($storeId, $categoryId));
        foreach ($amFilters as $filter) {
            if (!$filter->getItemsCount() || !$filter->getData('attribute_model')) {
                continue;
            }

            $this->filterRenderer->render($result, $filter, $storeId);
        }

        return $result;
    }

    private function getCatalogLayer(int $storeId, int $categoryId): Layer
    {
        $currentCategory = $this->categoryRepository->get($categoryId, $storeId);
        $catalogLayer = $this->layerResolver->get();
        $catalogLayer->setCurrentCategory($currentCategory);

        $catalogLayer->getCurrentCategory();
        $catalogLayer->getState();
        $catalogLayer->getStateKey();

        return $catalogLayer;
    }
}
