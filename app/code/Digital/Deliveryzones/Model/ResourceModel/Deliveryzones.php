<?php
namespace Digital\Deliveryzones\Model\ResourceModel;

class Deliveryzones extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('digital_deliveryzones', 'deliveryzones_id');
    }
}
