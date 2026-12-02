<?php
/**
 * Copyright © 2016 Magento. All rights reserved.
 * See COPYING.txt for license details.
 */
//use Magento\Reports\Block\Adminhtml\Grid;
 
namespace Digital\CustomReport\Block\Adminhtml\Bakery;

/**
 * Backend Report Sold Product Content Block
 *
 * @author     Magento Core Team <core@magentocommerce.com>
 */
 //use Magento\Reports\Block\Adminhtml\Grid;
class Order extends \Magento\Backend\Block\Widget\Grid\Container
{
    /**
     * @var string
     */
    protected $_blockGroup = 'Digital_CustomReport';
    
    //protected $_template = 'Digital_CustomReport::report/grid.phtml';

    /**
     * Initialize container block settings
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_blockGroup = 'Digital_CustomReport';
        $this->_controller = 'adminhtml_bakery_order';
        $this->_headerText = __('Products Ordered');
        parent::_construct();
        $this->buttonList->remove('add');
         $this->addButton(
             'filter_form_submit',
             ['label' => __('Show Report'), 'class' => 'primary', 'id' => 'submitBtn']
         );
    }
}
