<?php
namespace Digital\Competition\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Entry extends AbstractDb
{
    protected function _construct()
    {
        $this->_init('digital_competition_entry', 'entry_id');
    }
}
