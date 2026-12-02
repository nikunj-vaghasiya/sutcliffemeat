<?php
namespace Digital\CustomReport\Model\ResourceModel\CustomReport;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{
    protected function _construct()
    {
        $this->_init(
            \Digital\CustomReport\Model\CustomReport::class,
            \Digital\CustomReport\Model\ResourceModel\CustomReport::class
        );
        $this->_map["fields"]["page_id"] = "main_table.page_id";
    }
}
