<?php
namespace Digital\Meatcuts\Block;

use Digital\Meatcuts\Model\ResourceModel\MeatcutsCategory\CollectionFactory as MeatcutsCategoryCollectionFactory;

class Tabs extends \Magento\Framework\View\Element\Template
{
	protected $meatcutsCategoryCollectionFactory;
	protected $meatcutsHelper;

	public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        MeatcutsCategoryCollectionFactory $meatcutsCategoryCollectionFactory,
        \Digital\Meatcuts\Helper\Data $meatcutsHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->meatcutsCategoryCollectionFactory = $meatcutsCategoryCollectionFactory;
        $this->meatcutsHelper = $meatcutsHelper;
    }

    /**
     * Get Banner Helper
     *
     * @return boolean|Collection
     */
    public function getMeatcutsHelper()
    {
        return $this->meatcutsHelper;
    }

    public function getMeatcutsCollections()
    {
    	$collection = $this->meatcutsCategoryCollectionFactory->create();
    	$selectField = ['meatcut_id', 'name', 'tab_svg', "url", "status"];
        $collection->addFieldToSelect($selectField);
        $collection->addFieldToFilter("status", 1);

        return $collection;
    }
}