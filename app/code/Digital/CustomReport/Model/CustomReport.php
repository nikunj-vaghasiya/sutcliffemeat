<?php

namespace Digital\CustomReport\Model;

class CustomReport extends \Magento\Framework\Model\AbstractModel
{
      
    protected function _construct()
    {
        $this->_init(\Digital\CustomReport\Model\ResourceModel\CustomReport::class);
    }
}
