<?php
namespace Digital\Meatcuts\Model\ResourceModel\MeatcutsCookingTips;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{
	protected $_idFieldName = 'tips_id';
	
	/**
	 * Define resource model
	 *
	 * @return void
	 */
	protected function _construct()
	{
		$this->_init(\Digital\Meatcuts\Model\MeatcutsCookingTips::class, \Digital\Meatcuts\Model\ResourceModel\MeatcutsCookingTips::class);
	}

	/**
     * Retrieve option array
     *
     * @return array
     */
    public function toOptionArray()
    {
        return parent::_toOptionArray('tips_id', 'title');
    }
}