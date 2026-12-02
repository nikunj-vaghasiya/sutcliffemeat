<?php
namespace Digital\Deliverydays\Block\Adminhtml\Deliverydays\Edit;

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
        $this->setId('deliverydays_tabs');
        $this->setDestElementId('edit_form');
        $this->setTitle(__('Delivery Day Information'));
    }
}
