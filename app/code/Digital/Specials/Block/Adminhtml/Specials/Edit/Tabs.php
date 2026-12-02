<?php
namespace Digital\Specials\Block\Adminhtml\Specials\Edit;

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
        $this->setId('specials_tabs');
        $this->setDestElementId('edit_form');
        $this->setTitle(__('Specials Information'));
    }
}
