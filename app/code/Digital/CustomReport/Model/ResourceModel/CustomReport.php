<?php
namespace Digital\CustomReport\Model\ResourceModel;

class CustomReport extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    protected function _construct()
    {
        $this->_init("invoice_report", "report_id");
    }
}
