<?php

namespace Digital\Careers\Model;

/**
 * Contactus Model
 *
 * @method \Digital\Careers\Model\Resource\Page _getResource()
 * @method \Digital\Careers\Model\Resource\Page getResource()
 */
class Careers extends \Magento\Framework\Model\AbstractModel
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(\Digital\Careers\Model\ResourceModel\Careers::class);
    }
}
