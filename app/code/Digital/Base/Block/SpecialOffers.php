<?php
namespace Digital\Base\Block;

use \Magento\Catalog\Block\Product\Context;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;

class SpecialOffers extends \Magento\Catalog\Block\Product\AbstractProduct
{
	protected $_categoryCollectionFactory;
	protected $_productCollectionFactory;
	protected $_storeManager;

	public function __construct(
		Context $context,
		CollectionFactory $categoryCollectionFactory,
		ProductCollectionFactory $productCollectionFactory,
		\Magento\Catalog\Block\Product\ListProduct $listProduct,
		\Magento\Store\Model\StoreManagerInterface $storeManager,
		array $data = []
	) {
		$this->_categoryCollectionFactory = $categoryCollectionFactory;
		$this->_productCollectionFactory = $productCollectionFactory;
		$this->listProduct = $listProduct;
		$this->_storeManager = $storeManager;
		parent::__construct($context, $data);
	}

	// public function getCategoryCollection()
	// {
	// 	$collection = $this->_categoryCollectionFactory->create();
	// 	$collection->addAttributeToSelect('*'); // Select all attributes
	// 	$collection->addIsActiveFilter(); // Select only active categories
	// 	return $collection;
	// }

	public function getBaseUrl() {
		return $this->_storeManager->getStore()->getBaseUrl();
	}
	public function getAllStoreSpecialCategory() {
		$collection = $this->_productCollectionFactory->create();
		$collection->addAttributeToSelect('*');
		$collection->setOrder('position', 'asc');
        $collection->setPageSize(10);
		$collection->addCategoryFilter($this->_categoryCollectionFactory->create()->getItemById(17));
		return $collection;
	}

	public function getOnlineSpecialCategory() {
		$collection = $this->_productCollectionFactory->create();
		$collection->addAttributeToSelect('*');
		$collection->addCategoryFilter($this->_categoryCollectionFactory->create()->getItemById(18));
		return $collection;
	}

	public function getAddToCartPostParams($product)
    {
        return $this->listProduct->getAddToCartPostParams($product);
    }
}