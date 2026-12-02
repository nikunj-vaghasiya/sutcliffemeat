<?php
namespace Digital\Deliveryzones\Block\Adminhtml\Deliveryzones\Edit;

/**
 * Admin page left menu
 */
class Tabs extends \Magento\Backend\Block\Widget\Tabs
{
    /**
     *
     * @return void
     */
    protected function _construct()
    {
        parent::_construct();
        $this->setId('deliveryzones_tabs');
        $this->setDestElementId('edit_form');
        $this->setTitle(__('Delivery Zone Information'));
    }
}
