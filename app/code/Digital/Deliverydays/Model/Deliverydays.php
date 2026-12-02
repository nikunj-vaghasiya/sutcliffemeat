<?php
namespace Digital\Deliverydays\Model;

class Deliverydays extends \Magento\Framework\Model\AbstractModel
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(\Digital\Deliverydays\Model\ResourceModel\Deliverydays::class);
    }
}
