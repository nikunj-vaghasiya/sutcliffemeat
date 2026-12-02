<?php
namespace Digital\Recipes\Block;

use Digital\Recipes\Model\ResourceModel\Recipes\CollectionFactory as RecipesCollectionFactory;
use Magento\Framework\View\Element\Template as Template;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Catalog\Block\Product\ListProduct;
use Magento\Catalog\Block\Product\Context;

class Recipesview extends \Magento\Catalog\Block\Product\AbstractProduct
{
    /**
     * @var RecipesCollectionFactory
     */
    protected $recipesCollectionFactory = null;

    /**
     * @var Collection
     */
    protected $recipesCollection;
    protected $templateProcessor;
    protected $proCollectionFactory;
    protected $productFactory;
    protected $listProduct;
    protected $storeManager;

    /**
     * AbstractSlider constructor.
     *
     * @param Template\Context        $context
     * @param RecipesCollectionFactory  $recipesCollectionFactory
     * @param Basehelper              $baseHelper
     * @param Recipeshelper         $recipesHelper
     * @param array                   $data
     */
    public function __construct(
        Context $context,
        RecipesCollectionFactory $recipesCollectionFactory,
        \Digital\Base\Helper\Data $baseHelper,
        \Digital\Recipes\Helper\Data $recipesHelper,
        \Digital\Recipes\Model\ResourceModel\Products\CollectionFactory $proCollectionFactory,
        \Magento\Widget\Model\Template\Filter $templateProcessor,
        CollectionFactory $productFactory,
        ListProduct $listProduct,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->recipesCollectionFactory = $recipesCollectionFactory;
        $this->baseHelper = $baseHelper;
        $this->recipesHelper = $recipesHelper;
        $this->proCollectionFactory = $proCollectionFactory;
        $this->templateProcessor = $templateProcessor;
        $this->productFactory   = $productFactory;
        $this->listProduct = $listProduct;
        $this->storeManager = $storeManager;
    }

    public function getImageFullPath($image_desktop)
    {
        return $this ->storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA).'digital/recipes/'.$image_desktop;
    }

    public function getProductCollection()
    {
        $productRecipes = $this->getRecipesProductsCollection()->getData();
        $products = array();
        if (count($productRecipes) > 0) {
            foreach($productRecipes as $itemRecipe)
            {
                $products[] = $itemRecipe['product_id'];
            }
        }        
        
        $productCollection = $this->productFactory->create();
        $productCollection->addFieldToFilter('entity_id', array('in' => $products))
                          ->addAttributeToSelect(['entity_id','id','url_key','image','name','price','special_price','status','small_image','thumbnail','visibility','updated_at'])
                          ->addAttributeToFilter('visibility', \Magento\Catalog\Model\Product\Visibility::VISIBILITY_BOTH)
                          ->addAttributeToFilter('status', \Magento\Catalog\Model\Product\Attribute\Source\Status::STATUS_ENABLED)
                          ->setPageSize(5)
                          ->setOrder('entity_id', 'DESC');
        return $productCollection;
    }
    
    

    /**
     * Get recipes collection
     *
     * @return boolean|Collection
     */
    public function getRecipesCollection()
    {
        $viewCollection = $this->recipesCollectionFactory ->create();
        $viewCollection->addFieldToSelect('*')->addFieldToFilter("recipes_id", $this->getRecipesId())->getFirstItem();
        return $viewCollection->getData();
    }


    public function getRecipesProductsCollection()
    {
        $prodCollection = $this->proCollectionFactory ->create();
        $prodCollection->addFieldToSelect('*')->addFieldToFilter("recipes_id", $this->getRecipesId());
        return $prodCollection;
    }

    /**
     * Get Recipes ID
     *
     * @return int
     */
    public function getRecipesId()
    {
        return $this->getRequest()->getParam('id');
    }

    /**
     * To Html
     *
     * @return string
     */
    public function getBaseHelper()
    {
        return $this->baseHelper;
    }

    /**
     * To Html
     *
     * @return string
     */
    public function getRecipesHelper()
    {
        return $this->recipesHelper;
    }

    public function filterOutputHtml($string) 
    {
        return $this->templateProcessor->filter($string);
    }
}
