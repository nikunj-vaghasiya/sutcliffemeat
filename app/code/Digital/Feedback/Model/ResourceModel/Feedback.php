<?php

namespace Digital\Feedback\Model\ResourceModel;

/**
 * Feedback Resource Model
 */
class Feedback extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('digital_feedback', 'feedback_id');
    }
}
