<?php
namespace Digital\Suppliers\Controller\Adminhtml\Suppliers;

use Digital\Suppliers\Controller\Adminhtml\AbstractSuppliers;

class Index extends AbstractSuppliers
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
        $this->_view->getPage()->getConfig()->getTitle()->prepend(__('Manage Suppliers'));
        $this->_view->renderLayout();
    }
    /* @codingStandardsIgnoreEnd */
}
