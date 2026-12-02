<?php
namespace Digital\Meatcuts\Block;

use Digital\Meatcuts\Model\MeatcutsCategoryFactory;
use Digital\Meatcuts\Model\ResourceModel\MeatcutsCuts\CollectionFactory;
use Digital\Meatcuts\Model\MeatcutsCutstypeFactory;

class View extends \Magento\Framework\View\Element\Template
{
	protected $meatcutsCategoryFactory;
	protected $meatcutsHelper;
    protected $cutsCollectionFactoryFactory;
    protected $meatcutsCutstypeFactory;

	public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        MeatcutsCategoryFactory $meatcutsCategoryFactory,
        \Digital\Meatcuts\Helper\Data $meatcutsHelper,
        CollectionFactory $cutsCollectionFactoryFactory,
        MeatcutsCutstypeFactory $meatcutsCutstypeFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->meatcutsCategoryFactory = $meatcutsCategoryFactory;
        $this->cutsCollectionFactoryFactory = $cutsCollectionFactoryFactory;
        $this->meatcutsCutstypeFactory = $meatcutsCutstypeFactory;
        $this->meatcutsHelper = $meatcutsHelper;
    }

    protected function _prepareLayout() {
        $data = $this->getMeatcutsCollections();

        $this->pageConfig->getTitle()->set(__($data->getSeoTitle()));
        $this->pageConfig->setDescription(__($data->getSeoDescription()));
        $this->pageConfig->setKeywords(__($data->getSeoKeyword()));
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
        $id = $this->getRequest()->getParam("categoryid");
        $collection = $this->meatcutsCategoryFactory->create()->load($id);
    	
        return $collection;
    }

    public function getCutsCollections($cutsids, $categoryId)
    {
        $ids = explode(",", $cutsids);
        $collection = $this->cutsCollectionFactoryFactory->create();
        $collection->addFieldToFilter('cuts_type', ['in' => $ids]);
        $collection->addFieldToFilter('category', $categoryId);
        $collection->addFieldToFilter("status", 1);
        $collection->setOrder('sortorder','ASC');
        
        return $collection;
    }

    public function getCutsTypeCollections($cutstypeid)
    {
        $collection = $this->meatcutsCutstypeFactory->create()->load($cutstypeid);
        
        return $collection;
    }
}