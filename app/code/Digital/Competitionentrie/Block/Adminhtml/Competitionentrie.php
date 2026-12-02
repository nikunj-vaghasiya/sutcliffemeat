<?php
/**
 * Adminhtml contactus list block
 *
 */
namespace Digital\Competitionentrie\Block\Adminhtml;

class Competitionentrie extends \Magento\Backend\Block\Widget\Grid\Container
{
    /**
     * Constructor
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_controller = 'adminhtml_competitionentrie';
        $this->_blockGroup = 'Digital_Competitionentrie';
        $this->_headerText = __('Competition Entry');
        parent::_construct();
        /*$this->_addButtonLabel = __('Add New Contact Us');
        if ($this->_isAllowedAction('Digital_Contactus::save')) {
        $this->buttonList->update('add', 'label', __('Add New Contact Us'));
        } else {
        $this->buttonList->remove('add');
        }*/
        $this->buttonList->remove('add');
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
