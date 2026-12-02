<?php

namespace Digital\Recipes\Model;

use Magento\Framework\DataObject\IdentityInterface;

class Products extends \Magento\Framework\Model\AbstractModel
{
    protected function _construct()
    {
        $this->_init(\Digital\Recipes\Model\ResourceModel\Products::class);
    }
}
