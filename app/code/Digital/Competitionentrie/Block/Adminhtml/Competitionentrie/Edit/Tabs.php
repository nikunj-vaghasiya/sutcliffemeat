<?php
namespace Digital\Competitionentrie\Block\Adminhtml\Competitionentrie\Edit;

/**
 * Admin contactus left menu
 */
class Tabs extends \Magento\Backend\Block\Widget\Tabs
{
    /**
     * Contactus Block tab
     *
     * @return void
     */
    protected function _construct()
    {
        parent::_construct();
        $this->setId('page_tabs');
        $this->setDestElementId('edit_form');
        $this->setTitle(__('Competition Entry Enquiry Information'));
    }
}
