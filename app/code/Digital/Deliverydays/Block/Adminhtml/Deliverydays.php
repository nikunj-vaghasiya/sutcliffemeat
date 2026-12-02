<?php
/**
 * Adminhtml warehouse list block
 *
 */
namespace Digital\Deliverydays\Block\Adminhtml;

class Deliverydays extends \Magento\Backend\Block\Widget\Grid\Container
{
    /**
     * Constructor
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_controller = 'adminhtml_deliverydays';
        $this->_blockGroup = 'Digital_Deliverydays';
        $this->_headerText = __('Deliverydays');
        $this->_addButtonLabel = __('Add New Delivery Day');
        parent::_construct();
        if ($this->_isAllowedAction('Digital_Deliverydays::save')) {
            /*$this->buttonList->update('add', 'label', __('Add New Delivery Day'));*/
            $this->buttonList->remove('add');
        } else {
            $this->buttonList->remove('add');
        }
    }
    
    /**
     * Check permission for passed action
     *
     * @param string $resourceId
     * @return bool
     */
    protected function _isAllowedAction($resourceId)
    {
        return $this->_authorization->isAllowed($resourceId);
    }
}
