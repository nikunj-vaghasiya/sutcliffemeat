<?php
namespace Digital\Competition\Model;

use Magento\Framework\Model\AbstractModel;

class Entry extends AbstractModel
{
    protected function _construct()
    {
        $this->_init(\Digital\Competition\Model\ResourceModel\Entry::class);
    }
}
