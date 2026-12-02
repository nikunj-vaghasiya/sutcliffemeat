<?php
/**
 * Adminhtml warehouse list block
 *
 */
namespace Digital\Specials\Block\Adminhtml;

class Specials extends \Magento\Backend\Block\Widget\Grid\Container
{
    /**
     * Constructor
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_controller = 'adminhtml_specials';
        $this->_blockGroup = 'Digital_Specials';
        $this->_headerText = __('Specials');
        $this->_addButtonLabel = __('Add New Specials');
        parent::_construct();
        if ($this->_isAllowedAction('Digital_Specials::save')) {
            $this->buttonList->update('add', 'label', __('Add New Specials'));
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
