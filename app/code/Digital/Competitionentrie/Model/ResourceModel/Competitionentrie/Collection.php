<?php
namespace Digital\Competitionentrie\Model\ResourceModel\Competitionentrie;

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
            \Digital\Competitionentrie\Model\Competitionentrie::class,
            \Digital\Competitionentrie\Model\ResourceModel\Competitionentrie::class
        );
    }
}
