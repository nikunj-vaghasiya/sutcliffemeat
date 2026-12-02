<?php
namespace Digital\Popup\Controller\Adminhtml;

use Digital\Popup\Api\Data\PopupInterfaceFactory;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Registry;

/**
 * Class AbstractPopup
 *
 * @package Digital\Popup\Controller\Adminhtml
 */
abstract class AbstractPopup extends Action
{
    /**
     * Authorization level of a basic admin session
     *
     * @see _isAllowed()
     */
    /* @codingStandardsIgnoreStart */
    const ADMIN_RESOURCE = 'Digital_Popup::popup';
    /* @codingStandardsIgnoreEnd */

    /**
     * Get Coreregistry
     *
     * @var Registry
     */
    protected $_coreRegistry = null;

    /**
     * @var PopupInterfaceFactory
     */
    protected $popupFactory;

    /**
     * AbstractPopup constructor.
     *
     * @param Context                $context
     * @param Registry               $coreRegistry
     * @param PopupInterfaceFactory  $popupFactory
     */
    public function __construct(
        Context $context,
        Registry $coreRegistry,
        PopupInterfaceFactory $popupFactory
    ) {
        parent::__construct($context);
        $this->_coreRegistry = $coreRegistry;
        $this->popupFactory = $popupFactory;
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
            'Digital_Popup::manager'
        )->_addBreadcrumb(
            __('Manage Popup'),
            __('Manage Popup')
        );
        return $this;
    }
    /* @codingStandardsIgnoreEnd */
}
