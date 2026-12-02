<?php
namespace Digital\Meatcuts\Model\ResourceModel;

class MeatcutsCuts extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{	
	public function __construct(
		\Magento\Framework\Model\ResourceModel\Db\Context $context
	) {
		parent::__construct($context);
	}
	
	protected function _construct()
	{
		$this->_init('digital_meatcuts_cuts', 'cuts_id');
	}
}