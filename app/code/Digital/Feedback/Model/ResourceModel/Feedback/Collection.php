<?php
namespace Digital\Feedback\Model\ResourceModel\Feedback;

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
            \Digital\Feedback\Model\Feedback::class,
            \Digital\Feedback\Model\ResourceModel\Feedback::class
        );
    }
}
