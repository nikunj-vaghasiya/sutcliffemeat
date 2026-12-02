<?php
namespace Digital\Suppliers\Controller\Adminhtml\Suppliers;

use Digital\Suppliers\Controller\Adminhtml\AbstractSuppliers;

class NewAction extends AbstractSuppliers
{

    /**
     * New Suppliers action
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
