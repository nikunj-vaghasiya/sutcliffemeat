<?php

namespace Digital\Careerprocess\Controller\Adminhtml\Careerprocess;



class Grid extends \Magento\Backend\App\Action

{

    /**

     * Customer grid action

     *

     * @return void

     */

    public function execute()

    {

        $this->_view->loadLayout(false);

        $this->_view->renderLayout();

    }

}

