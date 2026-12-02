<?php

namespace Digital\Deliveryzones\Model\ResourceModel\Deliveryzones;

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
            \Digital\Deliveryzones\Model\Deliveryzones::class,
            \Digital\Deliveryzones\Model\ResourceModel\Deliveryzones::class
        );
        $this->_map['fields']['page_id'] = 'main_table.page_id';
    }
}
