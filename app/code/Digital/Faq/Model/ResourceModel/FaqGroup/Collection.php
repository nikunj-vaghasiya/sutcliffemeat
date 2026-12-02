<?php
namespace Digital\Faq\Model\ResourceModel\FaqGroup;

use Digital\Faq\Model\FaqGroup as FaqGroupModel;
use Digital\Faq\Model\ResourceModel\AbstractCollection;
use Digital\Faq\Model\ResourceModel\FaqGroup as FaqGroupResourceModel;

class Collection extends AbstractCollection
{
    /*@codingStandardsIgnoreStart*/
    public $_idFieldName = 'faqgroup_id';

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
            FaqGroupModel::class,
            FaqGroupResourceModel::class
        );
        $this->_map['fields']['faqgroup_id'] = 'main_table.faqgroup_id';
        $this->_map['fields']['store'] = 'store_table.store_id';
    }

    /**
     * Retrieve option array
     *
     * @return array
     */
    public function toOptionArray()
    {
        return parent::_toOptionArray('faqgroup_id', 'groupname');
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
        $this->performAfterLoad('digital_faqgroup_store', 'faqgroup_id');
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
        $this->joinStoreRelationTable('digital_faqgroup_store', 'faqgroup_id');
    }
}
