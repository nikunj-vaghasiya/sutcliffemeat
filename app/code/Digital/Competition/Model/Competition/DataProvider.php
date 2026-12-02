<?php
namespace Digital\Competition\Model\Competition;

use Digital\Competition\Api\Data\CompetitionInterface;
use Digital\Competition\Model\ImageField;
use Digital\Competition\Model\ImageUploader;
use Digital\Competition\Model\ResourceModel\Competition\CollectionFactory;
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
        /** @var CompetitionInterface | \Digital\Competition\Model\Competition $competition */
        $competition = $this->coreRegistry->registry('current_competition');
        if ($competition && $competition->getId()) {
            $competitionData = $competition->getData();
            foreach (ImageField::getField() as $field) {
                unset($competitionData[$field]);
                $imageName = $competition->getData($field);
                if ($imageSrc = $competition->getImageUrl($imageName)) {
                    try {
                        $size = $this->imageUploader->getSize($imageName);
                    } catch (\Exception $e) {
                        $size = 'undefined';
                    }
                    $competitionData[$field][] = [
                        'name' => $imageName,
                        'url' => $imageSrc,
                        'size' => $size,
                    ];
                }
            }
            $this->loadedData[$competition->getId()] = $competitionData;
        } else {
            $this->loadedData = [];
        }

        return $this->loadedData;
    }
}
