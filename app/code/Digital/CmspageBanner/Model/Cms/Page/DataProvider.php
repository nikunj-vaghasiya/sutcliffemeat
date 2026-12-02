<?php
/**
 * Copyright © 2013-2017 Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Digital\CmspageBanner\Model\Cms\Page;

use Magento\Cms\Api\Data\PageInterface;
use Magento\Cms\Api\PageRepositoryInterface;
use Magento\Cms\Model\PageFactory;
use Magento\Cms\Model\Page\CustomLayoutManagerInterface;
use Magento\Cms\Model\ResourceModel\Page\CollectionFactory;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\AuthorizationInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Ui\DataProvider\Modifier\PoolInterface;
use Psr\Log\LoggerInterface;

class DataProvider extends \Magento\Cms\Model\Page\DataProvider
{
    /**
     * @var PageRepositoryInterface
     */
    private $pageRepository;

    /**
     * @var AuthorizationInterface
     */
    private $auth;

    /**
     * @var RequestInterface
     */
    private $request;

    /**
     * @var CustomLayoutManagerInterface
     */
    private $customLayoutManager;

    /**
     * @var PageFactory
     */
    private $pageFactory;

    /**
     * @var LoggerInterface
     */
    private $logger;

    /**
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $pageCollectionFactory
     * @param DataPersistorInterface $dataPersistor
     * @param array $meta
     * @param array $data
     * @param PoolInterface|null $pool
     * @param AuthorizationInterface|null $auth
     * @param RequestInterface|null $request
     * @param CustomLayoutManagerInterface|null $customLayoutManager
     * @param PageRepositoryInterface|null $pageRepository
     * @param PageFactory|null $pageFactory
     * @param LoggerInterface|null $logger
     * @SuppressWarnings(PHPMD.ExcessiveParameterList)
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $pageCollectionFactory,
        DataPersistorInterface $dataPersistor,
        array $meta = [],
        array $data = [],
        PoolInterface $pool = null,
        ? AuthorizationInterface $auth = null,
        ? RequestInterface $request = null,
        ? CustomLayoutManagerInterface $customLayoutManager = null,
        ? PageRepositoryInterface $pageRepository = null,
        ? PageFactory $pageFactory = null,
        ? LoggerInterface $logger = null
    ) {
        parent::__construct(
            $name,
            $primaryFieldName,
            $requestFieldName,
            $pageCollectionFactory,
            $dataPersistor,
            $meta,
            $data,
            $pool
        );
        $this->collection = $pageCollectionFactory->create();
        $this->dataPersistor = $dataPersistor;
        $this->auth = $auth ?? ObjectManager::getInstance()->get(AuthorizationInterface::class);
        $this->meta = $this->prepareMeta($this->meta);
        $this->request = $request ?? ObjectManager::getInstance()->get(RequestInterface::class);
        $this->customLayoutManager = $customLayoutManager ??
        ObjectManager::getInstance()->get(CustomLayoutManagerInterface::class);
        $this->pageRepository = $pageRepository ?? ObjectManager::getInstance()->get(PageRepositoryInterface::class);
        $this->pageFactory = $pageFactory ?: ObjectManager::getInstance()->get(PageFactory::class);
        $this->logger = $logger ?: ObjectManager::getInstance()->get(LoggerInterface::class);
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
        $page = $this->getCurrentPage();
        $this->loadedData[$page->getId()] = $page->getData();
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $storeManager = $objectManager->get(\Magento\Store\Model\StoreManagerInterface::class);
        $currentStore = $storeManager->getStore();
        $media_url = $currentStore->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
        $this->loadedData[$page->getId()]['banner'] = $page->getBanner();
        $bannerarray = [];
        if ($page->getBanner()) {
            /* @codingStandardsIgnoreStart */
            $type = getimagesize($media_url . "cms/banner/tmp/" . $page->getBanner());
            /* @codingStandardsIgnoreEnd */
            $bannerarray[0]['name'] = $page->getBanner();
            $bannerarray[0]['url'] = $media_url . "cms/banner/tmp/" . $page->getBanner();
            $bannerarray[0]['size'] = $type['bits'];
            $bannerarray[0]['type'] = $type['mime'];
            $this->loadedData[$page->getId()]['banner'] = $bannerarray;
        }

        if ($page->getCustomLayoutUpdateXml() || $page->getLayoutUpdateXml()) {
            //Deprecated layout update exists.
            $this->loadedData[$page->getId()]['layout_update_selected'] = '_existing_';
        }

        if (isset($this->loadedData)) {
            return $this->loadedData;
        }
    }

    /**
     * Return current page
     *
     * @return PageInterface
     */
    private function getCurrentPage(): PageInterface
    {
        $pageId = $this->getPageId();
        if ($pageId) {
            try {
                $page = $this->pageRepository->getById($pageId);
            } catch (LocalizedException $exception) {
                $page = $this->pageFactory->create();
            }

            return $page;
        }

        $data = $this->dataPersistor->get('cms_page');
        if (empty($data)) {
            return $this->pageFactory->create();
        }
        $this->dataPersistor->clear('cms_page');

        return $this->pageFactory->create()
            ->setData($data);
    }

    /**
     * Returns current page id from request
     *
     * @return int
     */
    private function getPageId(): int
    {
        return (int) $this->request->getParam($this->getRequestFieldName());
    }
}
