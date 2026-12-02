<?php

namespace Digital\Competitionentrie\Model;

/**
 * Competitionentrie Model
 *
 * @method \Digital\Competitionentrie\Model\Resource\Page _getResource()
 * @method \Digital\Competitionentrie\Model\Resource\Page getResource()
 */
class Competitionentrie extends \Magento\Framework\Model\AbstractModel
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(\Digital\Competitionentrie\Model\ResourceModel\Competitionentrie::class);
    }
}
