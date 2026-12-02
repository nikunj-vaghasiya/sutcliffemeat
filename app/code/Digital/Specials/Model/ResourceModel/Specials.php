<?php
namespace Digital\Specials\Model\ResourceModel;

class Specials extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('digital_specials', 'specials_id');
    }
}
