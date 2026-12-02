<?php
namespace Digital\Suppliers\Controller\Adminhtml;

use Digital\Suppliers\Api\Data\SuppliersInterfaceFactory;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Registry;

/**
 * Class AbstractSuppliers
 *
 * @package Digital\Suppliers\Controller\Adminhtml
 */
abstract class AbstractSuppliers extends Action
{
    /**
     * Authorization level of a basic admin session
     *
     * @see _isAllowed()
     */
    /* @codingStandardsIgnoreStart */
    const ADMIN_RESOURCE = 'Digital_Suppliers::suppliers';
    /* @codingStandardsIgnoreEnd */

    /**
     * Get Coreregistry
     *
     * @var Registry
     */
    protected $_coreRegistry = null;

    /**
     * @var SuppliersInterfaceFactory
     */
    protected $suppliersFactory;

    /**
     * AbstractSuppliers constructor.
     *
     * @param Context                $context
     * @param Registry               $coreRegistry
     * @param SuppliersInterfaceFactory  $suppliersFactory
     */
    public function __construct(
        Context $context,
        Registry $coreRegistry,
        SuppliersInterfaceFactory $suppliersFactory
    ) {
        parent::__construct($context);
        $this->_coreRegistry = $coreRegistry;
        $this->suppliersFactory = $suppliersFactory;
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
            'Digital_Suppliers::manager'
        )->_addBreadcrumb(
            __('Manage Suppliers'),
            __('Manage Suppliers')
        );
        return $this;
    }
    /* @codingStandardsIgnoreEnd */
}
