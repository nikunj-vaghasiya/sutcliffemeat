<?php
namespace Digital\Suppliers\Model\ResourceModel\Suppliers;

use Digital\Suppliers\Model\Suppliers;
use Digital\Suppliers\Model\ResourceModel\Suppliers as SuppliersResourceModel;
use Digital\Base\Model\Source\Status;
use Digital\Suppliers\Model\ResourceModel\AbstractCollection;

class Collection extends AbstractCollection
{
    /**
     * Primary column
     *
     * @var string
     */
    protected $_idFieldName = 'suppliers_id';

    protected $_previewFlag;

    /**
     * Initialize resource collection
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init(Suppliers::class, SuppliersResourceModel::class);
        $this->_map['fields']['suppliers_id'] = 'main_table.suppliers_id';
        $this->_map['fields']['store'] = 'store_table.store_id';
    }

    /**
     * Only get enable suppliers
     *
     * @return Collection
     */
    public function addActiveStatusFilter()
    {
        return $this->addFieldToFilter('status', Status::STATUS_ENABLED);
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
        $this->performAfterLoad('digital_suppliers_store', 'suppliers_id');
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
        $this->joinStoreRelationTable('digital_suppliers_store', 'suppliers_id');
    }
}
