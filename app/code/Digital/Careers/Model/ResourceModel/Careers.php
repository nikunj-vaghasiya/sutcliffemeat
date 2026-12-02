<?php

namespace Digital\Careers\Model\ResourceModel;

/**
 * Contactus Resource Model
 */
class Careers extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('digital_careers', 'careers_id');
    }
}
