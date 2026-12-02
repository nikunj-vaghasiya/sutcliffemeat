<?php
namespace Digital\Competition\Controller\Adminhtml\Competition;

use Digital\Competition\Controller\Adminhtml\AbstractCompetition;

class NewAction extends AbstractCompetition
{

    /**
     * New Competition action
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
