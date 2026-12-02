<?php
namespace Digital\Competition\Model\Entry;

use Digital\Competition\Model\ResourceModel\Entry\CollectionFactory;
use Magento\Store\Model\StoreManagerInterface;
class DataProvider extends \Magento\Ui\DataProvider\AbstractDataProvider
{
    /**
     * @var array
     */
    protected $loadedData;

    protected $collection;
    protected $storeManager;

    // @codingStandardsIgnoreStart
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        StoreManagerInterface $storeManager,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        $this->storeManager = $storeManager;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }
    // @codingStandardsIgnoreEnd
    
    public function getData()
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }

        $mediaUrl = $this->storeManager
            ->getStore()
            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);

        $items = $this->collection->getItems();
        foreach ($items as $competition) {
            $data = $competition->getData();

            if (!empty($data['image'])) {
                $data['image'] = $mediaUrl . $data['image'];
            }

            $this->loadedData[$competition->getEntryId()] = $data;
        }

        return $this->loadedData;
    }

}