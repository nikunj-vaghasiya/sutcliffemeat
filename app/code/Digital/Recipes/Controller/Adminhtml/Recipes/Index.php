<?php
namespace Digital\Recipes\Controller\Adminhtml\Recipes;

use Digital\Recipes\Controller\Adminhtml\AbstractRecipes;

class Index extends AbstractRecipes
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
        $this->_view->getPage()->getConfig()->getTitle()->prepend(__('Manage Recipes'));
        $this->_view->renderLayout();
    }
    /* @codingStandardsIgnoreEnd */
}
