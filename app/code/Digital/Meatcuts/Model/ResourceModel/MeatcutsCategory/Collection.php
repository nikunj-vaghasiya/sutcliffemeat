<?php
namespace Digital\Meatcuts\Model\ResourceModel\MeatcutsCategory;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{
	protected $_idFieldName = 'meatcut_id';
	
	/**
	 * Define resource model
	 *
	 * @return void
	 */
	protected function _construct()
	{
		$this->_init(\Digital\Meatcuts\Model\MeatcutsCategory::class, \Digital\Meatcuts\Model\ResourceModel\MeatcutsCategory::class);
	}
}