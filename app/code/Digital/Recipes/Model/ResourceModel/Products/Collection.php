<?php

namespace Digital\Recipes\Model\ResourceModel\Products;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{
    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(
            \Digital\Recipes\Model\Products::class,
            \Digital\Recipes\Model\ResourceModel\Products::class
        );
    }
}
