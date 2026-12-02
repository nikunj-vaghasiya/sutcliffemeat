<?php
namespace Digital\Specials\Model;

class Specials extends \Magento\Framework\Model\AbstractModel
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(\Digital\Specials\Model\ResourceModel\Specials::class);
    }
}
