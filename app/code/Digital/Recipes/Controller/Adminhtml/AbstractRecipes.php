<?php
namespace Digital\Recipes\Controller\Adminhtml;

use Digital\Recipes\Api\Data\RecipesInterfaceFactory;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Registry;
use Magento\Ui\Component\MassAction\Filter;

/**
 * Class AbstractRecipes
 *
 * @package Digital\Recipes\Controller\Adminhtml
 */
abstract class AbstractRecipes extends Action
{
    /**
     * Authorization level of a basic admin session
     *
     * @see _isAllowed()
     */
    /* @codingStandardsIgnoreStart */
    const ADMIN_RESOURCE = 'Digital_Recipes::recipes';
    /* @codingStandardsIgnoreEnd */

    /**
     * Get Coreregistry
     *
     * @var Registry
     */
    protected $_coreRegistry = null;

    /**
     * @var RecipesInterfaceFactory
     */
    protected $recipesFactory;
    protected $proCollectionFactory;
    protected $filter;

    /**
     * AbstractRecipes constructor.
     *
     * @param Context                $context
     * @param Registry               $coreRegistry
     * @param RecipesInterfaceFactory  $recipesFactory
     */
    public function __construct(
        Context $context,
        Registry $coreRegistry,
        \Digital\Recipes\Model\ResourceModel\Products\CollectionFactory $proCollectionFactory,
        RecipesInterfaceFactory $recipesFactory,
        Filter $filter
    ) {
        parent::__construct($context);
        $this->_coreRegistry = $coreRegistry;
        $this->proCollectionFactory = $proCollectionFactory;
        $this->recipesFactory = $recipesFactory;
        $this->filter = $filter;
    }

    /**
     * Init action
     *
     * @return $this
     */

    /* @codingStandardsIgnoreStart */
    protected function _initAction()
    {
        $this->_view->loadLayout();
        $this->_setActiveMenu(
            'Digital_Recipes::manager'
        )->_addBreadcrumb(
            __('Manage Recipes'),
            __('Manage Recipes')
        );
        return $this;
    }
    /* @codingStandardsIgnoreEnd */
}
