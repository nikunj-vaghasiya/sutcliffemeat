<?php

namespace Digital\Feedback\Model;

/**
 * Feedback Model
 *
 * @method \Digital\Feedback\Model\Resource\Page _getResource()
 * @method \Digital\Feedback\Model\Resource\Page getResource()
 */
class Feedback extends \Magento\Framework\Model\AbstractModel
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(\Digital\Feedback\Model\ResourceModel\Feedback::class);
    }
}
