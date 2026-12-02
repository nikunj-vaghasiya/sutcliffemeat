<?php

namespace Digital\Recipes\Model\ResourceModel;

/**
 * ProductsGrid mysql resource
 */
class Products extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('digital_recipes_products', 'product_id');
    }
}
