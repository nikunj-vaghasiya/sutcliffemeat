<?php
namespace Digital\Meatcuts\Model\MeatcutsCookingTips;
 
use Digital\Meatcuts\Model\ResourceModel\MeatcutsCookingTips\CollectionFactory;
use Magento\Framework\Registry;
use Magento\Store\Model\StoreManagerInterface;
 
class DataProvider extends \Magento\Ui\DataProvider\AbstractDataProvider
{
    protected $collection;
    protected $coreRegistry;
    protected $loadedData;
    protected $storeManager;

    /**
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $meatcutsCookingTipsCollectionFactory
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $meatcutsCookingTipsCollectionFactory,
        Registry $registry,
        StoreManagerInterface $storeManager,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $meatcutsCookingTipsCollectionFactory->create();
        $this->coreRegistry = $registry;
        $this->storeManager = $storeManager;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }
 
    /**
     * Get data
     *
     * @return array
     */
    public function getData()
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }
        $items = $this->collection->getItems();
        foreach ($items as $category) {
            $categoryData = $category->getData();
            $field = "image";
            unset($categoryData[$field]);
            $imageName = $category->getData($field);
            if ($category->getImage()) {
                $categoryData[$field][] = [
                    'name' => $imageName,
                    'url' => $this->getMediaUrl() . $category->getImage(),
                ];
            }
            $this->loadedData[$category->getData('tips_id')] = $categoryData;
        }

        return $this->loadedData;
    }

    /**
     * Get media url
     *
     * @return string
     * @throws NoSuchEntityException
     */
    public function getMediaUrl()
    {
        $mediaUrl = $this->storeManager->getStore()
            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA) . 'meatcuts/cookingtips/image/';
        return $mediaUrl;
    }
}