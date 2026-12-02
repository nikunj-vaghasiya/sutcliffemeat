<?php
namespace Digital\Competition\Helper;

use Digital\Competition\Model\ImageUploader;
use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Eav\Model\Config as EavConfig;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\Filesystem;
use Magento\Framework\Image\AdapterFactory;
use Magento\Framework\UrlInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\App\ObjectManager;
 
class Data extends AbstractHelper
{
    /* @codingStandardsIgnoreStart */
    const THUMBNAIL_WIDTH = 75;

    const THUMBNAIL_HEIGHT = 75;

    const XML_PATH_PAGE_TITLE = "competition_section/general/title";

    const XML_PATH_MAIN_BANNER = "competition_section/general/main_banner";

    const XML_PATH_COMPETITION_ENABLED = "competition_section/general/enable";
    const XML_PATH_RECIPIENT_EMAIL = "competition_section/general/recipient_email";
    const XML_PATH_EMAIL_IDENTITY = 'competition_section/general/competition_sender_identity';

   /* @codingStandardsIgnoreEnd */

    /**
     * @var Filesystem
     */
    private $filesystem;

    /**
     * @var Filesystem\Directory\WriteInterface
     */
    private $directory;

    /**
     * @var AdapterFactory
     */
    private $imageFactory;

    protected $_scopeConfig;

    /**
     * @var StoreManagerInterface
     */
    private $storeManager;

    /**
     * @var CategoryRepositoryInterface
     */
    private $categoryRepository;

    protected $_storeInterface;

    /**
     * @var EavConfig
     */
    private $eavConfig;

    /**
     * @var ImageUploader
     */
    private $imageUploader;

    protected $_customerSession;

    /**
     * @var DataPersistorInterface
     */
    private $dataPersistor;

    private $postData = null;

    /**
     * Data constructor.
     *
     * @param Context                     $context
     * @param StoreManagerInterface       $storeManager
     * @param AdapterFactory              $imageFactory
     * @param CategoryRepositoryInterface $categoryRepository
     * @param EavConfig                   $eavConfig
     * @param ImageUploader               $imageUploader
     * @param Filesystem                  $filesystem
     * @throws \Magento\Framework\Exception\FileSystemException
     */
    public function __construct(
        Context $context,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        StoreManagerInterface $storeManager,
        AdapterFactory $imageFactory,
        CategoryRepositoryInterface $categoryRepository,
        \Magento\Store\Model\StoreManagerInterface $storeInterface,
        EavConfig $eavConfig,
        ImageUploader $imageUploader,
        Filesystem $filesystem,
        \Magento\Customer\Model\Session $customerSession
    ) {
        parent::__construct($context);
        $this->_scopeConfig = $scopeConfig;
        $this->filesystem = $filesystem;
        $this->directory = $filesystem->getDirectoryWrite(DirectoryList::MEDIA);
        $this->imageFactory = $imageFactory;
        $this->storeManager = $storeManager;
        $this->_storeInterface = $storeInterface;
        $this->categoryRepository = $categoryRepository;
        $this->eavConfig = $eavConfig;
        $this->imageUploader = $imageUploader;
        $this->_customerSession = $customerSession;
    }

    /**
     * Get Resize Image
     *
     * @param imagename $imageName
     * @param integer   $width
     * @param integer   $height
     * @return boolean|string
     * @throws \Exception
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getResizeImage($imageName, $width = self::THUMBNAIL_WIDTH, $height = self::THUMBNAIL_HEIGHT)
    {
        $directoryRead = $this->filesystem->getDirectoryRead(DirectoryList::MEDIA);
        $imageUploader = $this->imageUploader;
        if (!$imageUploader->isFile($imageName)) {
            return false;
        }
        $cacheDirectory = $imageUploader->getBasePath() . '/cache/' . $width . 'x' . $height . '/';
        $absolutePath = $directoryRead->getAbsolutePath($imageUploader->getBasePath()) . '/' . $imageName;
        $imageResized = $directoryRead->getAbsolutePath($cacheDirectory) . $imageName;
        if (!$this->directory->isFile($imageResized)) {
            /** @var \Magento\Framework\Image\Adapter\AbstractAdapter $imageResize */
            $imageResize = $this->imageFactory->create();
            $imageResize->open($absolutePath);
            $imageResize->constrainOnly(false);
            $imageResize->keepTransparency(true);
            $imageResize->keepFrame(false);
            $imageResize->keepAspectRatio(true);
            $imageResize->resize($width, $height);
            $imageResize->save($imageResized);
        }
        $resizeURL = $this->getBaseMediaUrl() . ltrim($cacheDirectory . $imageName, '/');

        return $resizeURL;
    }

    /**
     * Get Image Name
     *
     * @param  imagename $imageName
     * @return boolean|string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getImageUrl($imageName)
    {
        return $this->imageUploader->getImageUrl($imageName);
    }

    /**
     * Get Basemediaurl
     *
     * @return mixed
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getBaseMediaUrl()
    {
        return $this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA);
    }

    /**
     * Get PageTitle
     *
     * @return string
     */
    public function getCompetitionPageTitle()
    {

        return $this->scopeConfig
            ->getValue(self::XML_PATH_PAGE_TITLE, \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }

     public function getMediaPath()
    {
        $mediaUrl = $this->_storeInterface
                         ->getStore()
                         ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);

        return $mediaUrl;
    }

     public function getMainBanner(){
        return $this->getMediaPath().'wysiwyg/enquiry/'.$this->scopeConfig->getValue(self::XML_PATH_MAIN_BANNER, \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }

    public function isModuleEnabled()
    {
        return $this->scopeConfig
            ->getValue(self::XML_PATH_COMPETITION_ENABLED, \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }

    /**
     * Get recipientemail
     */
    public function getRecipientemail()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_RECIPIENT_EMAIL,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get Email Identity
     */
    public function getEmailIdentity()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_EMAIL_IDENTITY,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get getDataPersistor
     */
    private function getDataPersistor()
    {
        if ($this->dataPersistor === null) {
            $this->dataPersistor = ObjectManager::getInstance()
                ->get(DataPersistorInterface::class);
        }
        return $this->dataPersistor;
    }

    public function getPostValue($key)
    {
        if (null === $this->postData) {
            $this->postData = (array) $this->getDataPersistor()->get('competition_entry');
            $this->getDataPersistor()->clear('competition_entry');
        }
        if (isset($this->postData[$key])) {
            return (string) $this->postData[$key];
        }
        return '';
    }

}
