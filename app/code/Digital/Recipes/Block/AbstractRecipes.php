<?php
namespace Digital\Recipes\Block;

use Digital\Recipes\Model\ResourceModel\Recipes\CollectionFactory as RecipesCollectionFactory;
use Magento\Framework\View\Element\Template as Template;

abstract class AbstractRecipes extends Template
{
    /**
     * @var RecipesCollectionFactory
     */
    protected $recipesCollectionFactory;

    /**
     * @var Collection
     */
    protected $recipesCollection;

    protected $cookathomeoptions;
    protected $cookemupcampingrecipesoptions;
    protected $christmasrecipesoptions;
    protected $winterwarmerrecipesoptions;
    protected $categoriesrecipesoptions;
    protected $proteinrecipesoptions;
    protected $urlInterface;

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
        Template\Context $context,
        RecipesCollectionFactory $recipesCollectionFactory,
        \Digital\Base\Helper\Data $baseHelper,
        \Digital\Recipes\Helper\Data $recipesHelper,
        \Digital\Recipes\Model\Source\Cookathomeoptions $cookathomeoptions,
        \Digital\Recipes\Model\Source\Cookemuprecipesoptions $cookemupcampingrecipesoptions,
        \Digital\Recipes\Model\Source\Christmasrecipesoptions $christmasrecipesoptions,
        \Digital\Recipes\Model\Source\Winterwarmerrecipesoptions $winterwarmerrecipesoptions,
        \Digital\Recipes\Model\Source\Categoriesrecipesoptions $categoriesrecipesoptions,
        \Digital\Recipes\Model\Source\Proteinrecipesoptions $proteinrecipesoptions,
        \Magento\Framework\UrlInterface $urlInterface,
        array $data = []
    ) {
        
        $this->recipesCollectionFactory = $recipesCollectionFactory;
        $this->baseHelper = $baseHelper;
        $this->recipesHelper = $recipesHelper;
        $this->cookathomeoptions = $cookathomeoptions;
        $this->cookemupcampingrecipesoptions = $cookemupcampingrecipesoptions;
        $this->christmasrecipesoptions = $christmasrecipesoptions;
        $this->winterwarmerrecipesoptions = $winterwarmerrecipesoptions;
        $this->categoriesrecipesoptions = $categoriesrecipesoptions;
        $this->proteinrecipesoptions = $proteinrecipesoptions;
        $this->urlInterface = $urlInterface;
        parent::__construct($context, $data);
    }

    protected function _prepareLayout()
    {
        parent::_prepareLayout();
        if ($this->getRecipesCollection()) {
            $pager = $this->getLayout()->createBlock(
                \Magento\Theme\Block\Html\Pager::class,
                'recipe.recipes.pager'
            )->setAvailableLimit([$this->getDefaultPageSize() => $this->getDefaultPageSize()])
                ->setShowPerPage(true)->setCollection(
                    $this->getRecipesCollection()
                );
            $this->setChild('pager', $pager);
            $this->getRecipesCollection()->load();
        }
        return $this;
    }
    public function getPagerHtml()
    {
        return $this->getChildHtml('pager');
    }

    /**
     * Get recipes collection
     *
     * @return boolean|Collection
     */
    public function getRecipesCollection()
    {

        if ($this->recipesCollection === null) {
            $page=($this->getRequest()->getParam('p'))? $this->getRequest()->getParam('p') : 1;
        $pageSize=($this->getRequest()->getParam('limit'))?
        $this->getRequest()->getParam('limit') : $this->getDefaultPageSize();
            $recipesCollection = $this->recipesCollectionFactory->create();
            $recipesCollection->addActiveStatusFilter();

            if(!$this->getRequest()->getParam('sortby'))
            {
                $recipesCollection->setOrder('sort_order', "ASC");
            }

            if($this->getRequest()->getParam('sortby') && $this->getRequest()->getParam('sortby')=='order')
            {
                $recipesCollection->setOrder('recipes_id', "ASC");
            }
           
            if($this->getRequest()->getParam('sortby') && $this->getRequest()->getParam('sortby')=='title')
            {
                $recipesCollection->setOrder('title', "ASC");
            }

            if($this->getRequest()->getParam('cookathome'))
            {
                $recipesCollection->addFieldToFilter('cookathome', array('eq' => $this->getRequest()->getParam('cookathome')));
            }
            if($this->getRequest()->getParam('cookemup'))
            {
                $recipesCollection->addFieldToFilter('cookemup_recipes', array('eq' => $this->getRequest()->getParam('cookemup')));
            }
            if($this->getRequest()->getParam('christmas'))
            {
                $recipesCollection->addFieldToFilter('christmas_recipes', array('eq' => $this->getRequest()->getParam('christmas')));
            }
            if($this->getRequest()->getParam('winter'))
            {
                $recipesCollection->addFieldToFilter('winter_warmer_recipes', array('eq' => $this->getRequest()->getParam('winter')));
            }
            if($this->getRequest()->getParam('serves'))
            {
                $recipesCollection->addFieldToFilter('serves', array('eq' => $this->getRequest()->getParam('serves')));
            }

            if($this->getRequest()->getParam('categories'))
            {
                $recipesCollection->addFieldToFilter('categories', array('eq' => $this->getRequest()->getParam('categories')));
            }

            if($this->getRequest()->getParam('protein'))
            {
                $recipesCollection->addFieldToFilter('protein', array('eq' => $this->getRequest()->getParam('protein')));
            }   


            $recipesCollection->setCurPage($page);
            $recipesCollection->setPageSize($pageSize);
            $this->recipesCollection = $recipesCollection;
        }


        return $this->recipesCollection;
    }

    public function getAllUniqueServes()
    {
        $collection = $this->recipesCollectionFactory->create();
        $collection->addFieldToFilter('status', 1);
        $collection->getSelect()->group('main_table.serves');

        return $collection;
    }

    public function getCurrentServes()
    {
        return $this->getRequest()->getParam('serves');
    }

    public function getCurrentCategories()
    {
        return $this->getRequest()->getParam('categories');
    }

    public function getCurrentProtein()
    {
        return $this->getRequest()->getParam('protein');
    }

    public function getHomeRecipesCollection() {
        $recipesCollection = $this->recipesCollectionFactory->create();
        $recipesCollection->addFieldToFilter('status', "1");
        $recipesCollection->setOrder('sort_order', "ASC");
        $recipesCollection->addFieldToFilter('show_on_homepage', "1");

        return $recipesCollection;
    }


    public function CookathomeOptions()
    {
        return $this->cookathomeoptions->toOptionArray();
    }

    public function CookemUpCampingRecipesOptions()
    {
        return $this->cookemupcampingrecipesoptions->toOptionArray();
    }

    public function ChristmasRecipesOptions()
    {
        return $this->christmasrecipesoptions->toOptionArray();
    }

    public function WinterWarmerRecipesOptions()
    {
        return $this->winterwarmerrecipesoptions->toOptionArray();
    }

    public function CategoriesRecipesoptions()
    {
        return $this->categoriesrecipesoptions->toOptionArray();
    }

    public function ProteinRecipesoptions()
    {
        return $this->proteinrecipesoptions->toOptionArray();
    }

    public function getCurrentUrl() {
        return $this->urlInterface->getUrl().'recipes';
    }

   /*
    protected function _toHtml()
    {
        if ($this->getRecipesCollection() && $this->getRecipesCollection()->getSize() > 0) {
            return parent::_toHtml();
        }

        return '';
    } */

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

    

    /* show per page recors in frontend*/
    public function getDefaultPageSize()
    {
        return $this->recipesHelper->getRecipesCollectionLimit();
    }
    
}
