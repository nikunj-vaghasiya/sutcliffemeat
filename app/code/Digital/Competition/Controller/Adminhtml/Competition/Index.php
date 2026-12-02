<?php
namespace Digital\Competition\Controller\Adminhtml\Competition;

use Digital\Competition\Controller\Adminhtml\AbstractCompetition;

class Index extends AbstractCompetition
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
        $this->_view->getPage()->getConfig()->getTitle()->prepend(__('Manage Competition'));
        $this->_view->renderLayout();
    }
    /* @codingStandardsIgnoreEnd */
}
