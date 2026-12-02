<?php
namespace Digital\Popup\Model\Popup;

use Digital\Popup\Api\Data\PopupInterface;
use Digital\Popup\Model\ImageField;
use Digital\Popup\Model\ImageUploader;
use Digital\Popup\Model\ResourceModel\Popup\CollectionFactory;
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
        /** @var PopupInterface | \Digital\Popup\Model\Popup $popup */
        $popup = $this->coreRegistry->registry('current_popup');
        if ($popup && $popup->getId()) {
            $popupData = $popup->getData();
            foreach (ImageField::getField() as $field) {
                unset($popupData[$field]);
                $imageName = $popup->getData($field);
                if ($imageSrc = $popup->getImageUrl($imageName)) {
                    try {
                        $size = $this->imageUploader->getSize($imageName);
                    } catch (\Exception $e) {
                        $size = 'undefined';
                    }
                    $popupData[$field][] = [
                        'name' => $imageName,
                        'url' => $imageSrc,
                        'size' => $size,
                    ];
                }
            }
            $this->loadedData[$popup->getId()] = $popupData;
        } else {
            $this->loadedData = [];
        }

        return $this->loadedData;
    }
}
