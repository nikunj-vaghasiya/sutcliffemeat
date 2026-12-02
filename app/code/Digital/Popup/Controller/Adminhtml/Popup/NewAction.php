<?php
namespace Digital\Popup\Controller\Adminhtml\Popup;

use Digital\Popup\Controller\Adminhtml\AbstractPopup;

class NewAction extends AbstractPopup
{

    /**
     * New Popup action
     *
     * @return void
     */
    /* @codingStandardsIgnoreStart */
    public function execute()
    {
        $this->_forward('edit');
    }
    /* @codingStandardsIgnoreEnd */
}
