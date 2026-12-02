<?php
namespace Digital\Recipes\Block;

use Digital\Base\Helper\Data as baseHelper;
use Digital\Recipes\Block\AbstractRecipes;
use Digital\Recipes\Helper\Data as recipesHelper;
use Digital\Recipes\Model\ResourceModel\Recipes\CollectionFactory as RecipesCollectionFactory;
use Magento\Framework\View\Element\Template as Template;

class Recipes extends AbstractRecipes
{
    /**
     * Slider constructor.
     *
     * @param Template\Context        $context
     * @param RecipesCollectionFactory  $recipesCollectionFactory
     * @param Basehelper              $baseHelper
     * @param Recipeshelper               $recipesHelper
     * @param array                   $data
     */

    /* @codingStandardsIgnoreStart */
    public function __construct(
        Template\Context $context,
        RecipesCollectionFactory $recipesCollectionFactory,
        baseHelper $baseHelper,
        recipesHelper $recipesHelper,
        \Digital\Recipes\Model\Source\Cookathomeoptions $cookathomeoptions,
        \Digital\Recipes\Model\Source\Cookemuprecipesoptions $cookemupcampingrecipesoptions,
        \Digital\Recipes\Model\Source\Christmasrecipesoptions $christmasrecipesoptions,
        \Digital\Recipes\Model\Source\Winterwarmerrecipesoptions $winterwarmerrecipesoptions,
        \Digital\Recipes\Model\Source\Categoriesrecipesoptions $categoriesrecipesoptions,
        \Digital\Recipes\Model\Source\Proteinrecipesoptions $proteinrecipesoptions,
        \Magento\Framework\UrlInterface $urlInterface,
        array $data = []
    ) {
        parent::__construct(
            $context,
            $recipesCollectionFactory,
            $baseHelper,
            $recipesHelper,
            $cookathomeoptions,
            $cookemupcampingrecipesoptions,
            $christmasrecipesoptions,
            $winterwarmerrecipesoptions,
            $categoriesrecipesoptions,
            $proteinrecipesoptions,
            $urlInterface,
            $data
        );
    }
    /* @codingStandardsIgnoreEnd */
}
