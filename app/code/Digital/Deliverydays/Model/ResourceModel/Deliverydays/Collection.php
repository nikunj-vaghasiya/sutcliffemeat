<?php

namespace Digital\Deliverydays\Model\ResourceModel\Deliverydays;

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
            \Digital\Deliverydays\Model\Deliverydays::class,
            \Digital\Deliverydays\Model\ResourceModel\Deliverydays::class
        );
        $this->_map['fields']['page_id'] = 'main_table.page_id';
    }
}
