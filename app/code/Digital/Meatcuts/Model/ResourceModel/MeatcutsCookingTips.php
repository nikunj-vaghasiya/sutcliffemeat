<?php
namespace Digital\Meatcuts\Model\ResourceModel;

class MeatcutsCookingTips extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{	
	public function __construct(
		\Magento\Framework\Model\ResourceModel\Db\Context $context
	) {
		parent::__construct($context);
	}
	
	protected function _construct()
	{
		$this->_init('digital_meatcuts_cooking_tips', 'tips_id');
	}
}