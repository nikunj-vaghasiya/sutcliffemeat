<?php
namespace Digital\Faq\Block\Index;

use Digital\Base\Helper\Data as BaseHelper;
use Digital\Faq\Api\FaqGroupRepositoryInterface;
use Digital\Faq\Helper\Data as HelperData;
use Digital\Faq\Model\ResourceModel\Faq\CollectionFactory;
use Digital\Faq\Model\ResourceModel\FaqGroup\CollectionFactory as FaqGroupCollectionFactory;
use Magento\Cms\Model\Page as CmsPage;
use Magento\Cms\Model\Template\FilterProvider;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\Registry;
use Magento\Framework\View\Element\Template;

class PageFaq extends Index
{
    /** @var CmsPage */
    private $cmsPage;

    /** @var Registry */
    private $registry;

    private $httpRequest;

    public function __construct(
        Template\Context $context,
        CollectionFactory $faqCollectionFactory,
        FaqGroupRepositoryInterface $faqGroupRepository,
        FaqGroupCollectionFactory $faqGroupCollectionFactory,
        FilterProvider $filterProvider,
        HelperData $helper,
        BaseHelper $baseHelper,
        CmsPage $cmsPage,
        Registry $registry,
        HttpRequest $httpRequest,
        array $data = []
    ) {
        $this->cmsPage  = $cmsPage;
        $this->registry = $registry;
        $this->httpRequest = $httpRequest;
        parent::__construct(
            $context,
            $faqCollectionFactory,
            $faqGroupRepository,
            $faqGroupCollectionFactory,
            $filterProvider,
            $helper,
            $baseHelper,
            $data
        );
    }

    /**
     * True when at least one FAQ is assigned to this CMS or category page.
     */
    public function hasFaqsForCurrentPage(): bool
    {
        return $this->getPageFaqCollection()->getSize() > 0;
    }

    /**
     * FAQs assigned to the current CMS page (by identifier) or category (by ID).
     * Uses FIND_IN_SET so the comma-stored column is searched correctly.
     */
    public function getPageFaqCollection()
    {
        $collection = $this->faqCollectionFactory->create();
        $collection->addFieldToFilter('status', 1);

        $pageIdentifier = $this->cmsPage->getIdentifier();
        $categoryId     = $this->getCurrentCategoryId();
        $fullActionName  = $this->httpRequest->getFullActionName();

        if ($pageIdentifier) {
            $collection->getSelect()->where(
                "FIND_IN_SET(?, main_table.cms_page_ids)",
                $pageIdentifier
            );
        } elseif ($categoryId) {
            $collection->getSelect()->where(
                "FIND_IN_SET(?, main_table.category_ids)",
                $categoryId
            );
        } elseif ($fullActionName) {
            // Custom route page (e.g. meatcuts_index_index)
                $conditions = [];
                $connection = $collection->getConnection();

                // a. Amasty Store Locator location ID (stored as "location_4")
                $amlocatorId = $this->registry->registry('amlocator_current_location_id');
                if ($amlocatorId) {
                    $conditions[] = $connection->quoteInto(
                        "FIND_IN_SET(?, main_table.route_handles)",
                        'location_' . (int)$amlocatorId
                    );
                }

                // b. Full action name (e.g. meatcuts_index_index)
                $conditions[] = $connection->quoteInto(
                    "FIND_IN_SET(?, main_table.route_handles)",
                    $fullActionName
                );

                // c. URL key — last segment of request URI (e.g. butchers-glendale)
                $requestUri  = trim($this->httpRequest->getRequestUri(), '/');
                $uriSegments = array_filter(explode('/', strtok($requestUri, '?')));
                $urlKey      = !empty($uriSegments) ? end($uriSegments) : '';
                if ($urlKey) {
                    $conditions[] = $connection->quoteInto(
                        "FIND_IN_SET(?, main_table.route_handles)",
                        $urlKey
                    );
                }

                $collection->getSelect()->where(implode(' OR ', $conditions));
        } else {
            // Not a CMS or category page — return empty
            $collection->addFieldToFilter('faq_id', ['null' => true]);
        }

        $collection->addFieldToFilter(
            'customer_group',
            [['null' => true], ['finset' => $this->helper->getCustomerGroupId()]]
        );
        $collection->addStoreFilter($this->baseHelper->getStoreId());
        $collection->setOrder('sortorder', 'ASC');

        return $collection;
    }

    /**
     * FAQ groups that have at least one FAQ on this page.
     */
    public function getFaqGroupCollectionForPage()
    {
        $groupIds = [];
        foreach ($this->getPageFaqCollection() as $faq) {
            if ($faq->getGroup()) {
                foreach (explode(',', $faq->getGroup()) as $gid) {
                    $groupIds[] = (int) $gid;
                }
            }
        }
        $groupIds = array_unique($groupIds);

        $groupCollection = $this->faqGroupCollectionFactory->create();
        $groupCollection->addFieldToFilter('status', 1);
        if (!empty($groupIds)) {
            $groupCollection->addFieldToFilter('faqgroup_id', ['in' => $groupIds]);
        } else {
            $groupCollection->addFieldToFilter('faqgroup_id', ['null' => true]);
        }
        $groupCollection->setOrder('sortorder', 'ASC');

        return $groupCollection;
    }

    /**
     * FAQs for a specific group, scoped to the current page.
     */
    public function getPageFaqCollectionByGroup($group)
    {
        $collection = $this->getPageFaqCollection();
        $collection->addFieldToFilter(
            'group',
            [['null' => true], ['finset' => $group]]
        );
        return $collection;
    }

    /** @return int|null */
    private function getCurrentCategoryId(): ?int
    {
        $category = $this->registry->registry('current_category');
        return $category ? (int) $category->getId() : null;
    }

    public function getAjaxUrl(): string
    {
        return $this->getUrl('faq/index/ajax');
    }
}
