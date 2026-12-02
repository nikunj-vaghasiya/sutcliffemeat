<?php
namespace Digital\Popup\Controller\Adminhtml\Popup;

use Digital\Popup\Controller\Adminhtml\AbstractPopup;

class Index extends AbstractPopup
{

    /**
     * Execute
     *
     * @return void
     */

    /* @codingStandardsIgnoreStart */
    public function execute()
    {
        $this->_initAction()->_addBreadcrumb(__('Content'), __('Content'));
        $this->_view->getPage()->getConfig()->getTitle()->prepend(__('Manage Popup'));
        $this->_view->renderLayout();
    }
    /* @codingStandardsIgnoreEnd */
}
