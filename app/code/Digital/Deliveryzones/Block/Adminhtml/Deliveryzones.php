<?php
/**
 * Adminhtml warehouse list block
 *
 */
namespace Digital\Deliveryzones\Block\Adminhtml;

class Deliveryzones extends \Magento\Backend\Block\Widget\Grid\Container
{
    /**
     * Constructor
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_controller = 'adminhtml_deliveryzones';
        $this->_blockGroup = 'Digital_Deliveryzones';
        $this->_headerText = __('Deliveryzones');
        $this->_addButtonLabel = __('Add New Delivery Zone');
        parent::_construct();
        if ($this->_isAllowedAction('Digital_Deliveryzones::save')) {
            $this->buttonList->update('add', 'label', __('Add New Delivery Zone'));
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
