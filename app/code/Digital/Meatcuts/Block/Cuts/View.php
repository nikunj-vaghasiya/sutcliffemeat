<?php
namespace Digital\Meatcuts\Block\Cuts;

use Digital\Meatcuts\Model\MeatcutsCutsFactory;
use Digital\Meatcuts\Model\ResourceModel\MeatcutsCookingTips\CollectionFactory;
use Digital\Meatcuts\Model\MeatcutsCategoryFactory;

class View extends \Magento\Framework\View\Element\Template
{
    protected $meatcutsCutsFactory;
	protected $cutsCollectionFactoryFactory;
	protected $meatcutsHelper;
    protected $meatcutsCategoryFactory;

	public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        MeatcutsCutsFactory $meatcutsCutsFactory,
        \Digital\Meatcuts\Helper\Data $meatcutsHelper,
        CollectionFactory $cutsCollectionFactoryFactory,
        MeatcutsCategoryFactory $meatcutsCategoryFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->meatcutsCutsFactory = $meatcutsCutsFactory;
        $this->cutsCollectionFactoryFactory = $cutsCollectionFactoryFactory;
        $this->meatcutsHelper = $meatcutsHelper;
        $this->meatcutsCategoryFactory = $meatcutsCategoryFactory;
    }

    protected function _prepareLayout() {
        $data = $this->getCutsCollections();

        $this->pageConfig->getTitle()->set(__($data->getSeoTitle()));
        $this->pageConfig->setDescription(__($data->getSeoDescription()));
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

    public function getCutsCollections()
    {
        $id = $this->getRequest()->getParam("id");
        $collection = $this->meatcutsCutsFactory->create()->load($id);
    	
        return $collection;
    }

    public function getCookingTipsCollections($cokkingIds)
    {
        $ids = explode(",", $cokkingIds);
        $collection = $this->cutsCollectionFactoryFactory->create()->addFieldToFilter('tips_id', ['in' => $ids]);
    
        return $collection;
    }

    public function getCutsCategoryCollections()
    {
        $id = $this->getRequest()->getParam("categoryid");
        $collection = $this->meatcutsCategoryFactory->create()->load($id);
    
        return $collection;
    }
}