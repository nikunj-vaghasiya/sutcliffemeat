<?php
namespace Digital\Recipes\Model\Recipes;

use Digital\Recipes\Api\Data\RecipesInterface;
use Digital\Recipes\Model\ImageField;
use Digital\Recipes\Model\ImageUploader;
use Digital\Recipes\Model\ResourceModel\Recipes\CollectionFactory;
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
        /** @var RecipesInterface | \Digital\Recipes\Model\Recipes $recipes */
        $recipes = $this->coreRegistry->registry('current_recipes');
        if ($recipes && $recipes->getId()) {
            $recipesData = $recipes->getData();
            foreach (ImageField::getField() as $field) {
                unset($recipesData[$field]);
                $imageName = $recipes->getData($field);
                if ($imageSrc = $recipes->getImageUrl($imageName)) {
                    try {
                        $size = $this->imageUploader->getSize($imageName);
                    } catch (\Exception $e) {
                        $size = 'undefined';
                    }
                    $recipesData[$field][] = [
                        'name' => $imageName,
                        'url' => $imageSrc,
                        'size' => $size,
                    ];
                }
            }
            $this->loadedData[$recipes->getId()] = $recipesData;
        } else {
            $this->loadedData = [];
        }

        return $this->loadedData;
    }
}
