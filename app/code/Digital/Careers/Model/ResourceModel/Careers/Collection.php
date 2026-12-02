<?php
namespace Digital\Careers\Model\ResourceModel\Careers;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{
    /**
     * Resource initialization
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(
            \Digital\Careers\Model\Careers::class,
            \Digital\Careers\Model\ResourceModel\Careers::class
        );
    }
}
