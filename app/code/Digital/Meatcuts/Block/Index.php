<?php
namespace Digital\Meatcuts\Block;

use Digital\Meatcuts\Model\ResourceModel\MeatcutsCategory\CollectionFactory as MeatcutsCategoryCollectionFactory;

class Index extends \Magento\Framework\View\Element\Template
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

    protected function _prepareLayout() {
        $this->pageConfig->getTitle()->set(__($this->getMeatcutsHelper()->getMainPageMetaTitle()));
        $this->pageConfig->setDescription(__($this->getMeatcutsHelper()->getMainPageMetaDescription()));
        $this->getLayout()->getBlock('page.main.title')->setPageTitle($this->getMeatcutsHelper()->getMainBannerTitle());
        return parent::_prepareLayout();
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
    	$selectField = ['meatcut_id', 'name', 'image', 'tab_svg', "url", "status", "title"];
        $collection->addFieldToSelect($selectField);
        $collection->addFieldToFilter("status", 1);

        return $collection;
    }
}