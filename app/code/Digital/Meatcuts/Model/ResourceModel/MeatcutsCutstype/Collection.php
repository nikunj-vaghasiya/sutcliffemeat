<?php
namespace Digital\Meatcuts\Model\ResourceModel\MeatcutsCutstype;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{
	protected $_idFieldName = 'cutstype_id';
	
	/**
	 * Define resource model
	 *
	 * @return void
	 */
	protected function _construct()
	{
		$this->_init(\Digital\Meatcuts\Model\MeatcutsCutstype::class, \Digital\Meatcuts\Model\ResourceModel\MeatcutsCutstype::class);
	}

	/**
     * Retrieve option array
     *
     * @return array
     */
    public function toOptionArray()
    {
        return parent::_toOptionArray('cutstype_id', 'name');
    }
}