<?php

namespace Digital\Competitionentrie\Model\ResourceModel;

/**
 * Competitionentrie Resource Model
 */
class Competitionentrie extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('digital_competitionentrie', 'competitionentrie_id');
    }
}
