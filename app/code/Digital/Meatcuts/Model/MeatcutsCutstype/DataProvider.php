<?php
namespace Digital\Meatcuts\Model\MeatcutsCutstype;
 
use Digital\Meatcuts\Model\ResourceModel\MeatcutsCutstype\CollectionFactory;
use Magento\Framework\Registry;
 
class DataProvider extends \Magento\Ui\DataProvider\AbstractDataProvider
{
    protected $collection;
    protected $coreRegistry;
    protected $loadedData;

    /**
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $meatcutsCutstypeCollectionFactory
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $meatcutsCutstypeCollectionFactory,
        Registry $registry,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $meatcutsCutstypeCollectionFactory->create();
        $this->coreRegistry = $registry;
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
            $this->loadedData[$category->getData('cutstype_id')] = $category->getData();
        }

        /*$category = $this->coreRegistry->registry('current_cutstype');

        if ($category && $category->getId()) {
            $categoryData = $category->getData();
            $this->loadedData[$category->getId()] = $categoryData;
        } else {
            $this->loadedData = [];
        }*/

        return $this->loadedData;
    }
}