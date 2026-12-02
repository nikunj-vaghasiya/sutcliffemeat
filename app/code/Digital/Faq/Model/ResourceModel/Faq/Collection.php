<?php
namespace Digital\Faq\Model\ResourceModel\Faq;

use Digital\Faq\Model\Faq as FaqModel;
use Digital\Faq\Model\ResourceModel\Faq as FaqResourceModel;
use Digital\Faq\Model\ResourceModel\FaqStore\AbstractCollection;

class Collection extends AbstractCollection
{
    /*@codingStandardsIgnoreStart*/
    public $_idFieldName = 'faq_id';


    protected $_previewFlag;
    /*@codingStandardsIgnoreEnd*/

    /**
     * Define resource model
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init(
            FaqModel::class,
            FaqResourceModel::class
        );
        $this->_map['fields']['faq_id'] = 'main_table.faq_id';
        $this->_map['fields']['store'] = 'store_table.store_id';
    }

    /**
     * Set first store flag
     *
     * @param bool $flag
     * @return $this
     */
    public function setFirstStoreFlag($flag = false)
    {
        $this->_previewFlag = $flag;
        return $this;
    }

    /**
     * Add filter by store
     *
     * @param int|array|\Magento\Store\Model\Store $store
     * @param bool $withAdmin
     * @return $this
     */
    public function addStoreFilter($store, $withAdmin = true)
    {
        if (!$this->getFlag('store_filter_added')) {
            $this->performAddStoreFilter($store, $withAdmin);
        }
        return $this;
    }

    /**
     * Perform operations after collection load
     *
     * @return $this
     */
    protected function _afterLoad()
    {
        $this->performAfterLoad('digital_faq_store', 'faq_id');
        $this->_previewFlag = false;

        return parent::_afterLoad();
    }

    /**
     * Perform operations before rendering filters
     *
     * @return void
     */
    protected function _renderFiltersBefore()
    {
        $this->joinStoreRelationTable('digital_faq_store', 'faq_id');
    }

    /*public function addFieldToFilter($field, $condition = null)
{
if ($field === 'group') {
$conditionSec = ['like' => '%' . $condition['eq'] . '%'];
return parent::addFieldToFilter($field, $conditionSec);
}
return parent::addFieldToFilter($field, $condition);
}*/
}
