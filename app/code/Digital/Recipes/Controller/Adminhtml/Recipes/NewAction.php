<?php
namespace Digital\Recipes\Controller\Adminhtml\Recipes;

use Digital\Recipes\Controller\Adminhtml\AbstractRecipes;

class NewAction extends AbstractRecipes
{

    /**
     * New Recipes action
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
