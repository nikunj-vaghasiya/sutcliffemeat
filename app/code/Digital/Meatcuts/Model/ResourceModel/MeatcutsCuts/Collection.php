<?php
namespace Digital\Meatcuts\Model\ResourceModel\MeatcutsCuts;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{
	protected $_idFieldName = 'cuts_id';
	
	/**
	 * Define resource model
	 *
	 * @return void
	 */
	protected function _construct()
	{
		$this->_init(\Digital\Meatcuts\Model\MeatcutsCuts::class, \Digital\Meatcuts\Model\ResourceModel\MeatcutsCuts::class);
	}
}