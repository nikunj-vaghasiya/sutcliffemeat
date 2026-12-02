<?php
namespace Digital\Suppliers\Model\Suppliers;

use Digital\Suppliers\Api\Data\SuppliersInterface;
use Digital\Suppliers\Model\ImageField;
use Digital\Suppliers\Model\ImageUploader;
use Digital\Suppliers\Model\ResourceModel\Suppliers\CollectionFactory;
use Magento\Framework\Registry;
use Magento\Ui\DataProvider\AbstractDataProvider;

class DataProvider extends AbstractDataProvider
{
    /**
     * @var array
     */
    protected $loadedData;

    /**
     * @var \Magento\Framework\Registry
     */
    protected $coreRegistry;

    /**
     * @var ImageUploader
     */
    private $imageUploader;

    /**
     * DataProvider constructor.
     *
     * @param name              $name
     * @param primaryfiledname  $primaryFieldName
     * @param requstfiledname   $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param ImageUploader     $imageUploader
     * @param Registry          $registry
     * @param array             $meta
     * @param array             $data
     */
    public function __construct(
        string $name,
        string $primaryFieldName,
        string $requestFieldName,
        CollectionFactory $collectionFactory,
        ImageUploader $imageUploader,
        Registry $registry,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        $this->coreRegistry = $registry;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
        $this->imageUploader = $imageUploader;
    }

    /**
     * @inheritdoc
     */
    public function getData()
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }
        /** @var SuppliersInterface | \Digital\Suppliers\Model\Suppliers $suppliers */
        $suppliers = $this->coreRegistry->registry('current_suppliers');
        if ($suppliers && $suppliers->getId()) {
            $suppliersData = $suppliers->getData();
            foreach (ImageField::getField() as $field) {
                unset($suppliersData[$field]);
                $imageName = $suppliers->getData($field);
                if ($imageSrc = $suppliers->getImageUrl($imageName)) {
                    try {
                        $size = $this->imageUploader->getSize($imageName);
                    } catch (\Exception $e) {
                        $size = 'undefined';
                    }
                    $suppliersData[$field][] = [
                        'name' => $imageName,
                        'url' => $imageSrc,
                        'size' => $size,
                    ];
                }
            }
            $this->loadedData[$suppliers->getId()] = $suppliersData;
        } else {
            $this->loadedData = [];
        }

        return $this->loadedData;
    }
}
