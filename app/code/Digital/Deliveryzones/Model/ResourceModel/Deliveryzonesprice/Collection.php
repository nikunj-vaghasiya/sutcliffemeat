<?php

namespace Digital\Deliveryzones\Model\ResourceModel\Deliveryzonesprice;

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
            \Digital\Deliveryzones\Model\Deliveryzonesprice::class,
            \Digital\Deliveryzones\Model\ResourceModel\Deliveryzonesprice::class
        );
    }
}
