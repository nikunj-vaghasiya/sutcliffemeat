<?php
namespace Digital\Competition\Model\ResourceModel\Entry;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct()
    {
        $this->_init(
            \Digital\Competition\Model\Entry::class,
            \Digital\Competition\Model\ResourceModel\Entry::class
        );
    }
}
