<?php
namespace Digital\Faq\Ui\Component\Listing\Column;

use Magento\Cms\Model\ResourceModel\Page\CollectionFactory as CmsPageCollectionFactory;
use Magento\Framework\Data\OptionSourceInterface;

class CmsPageOptions implements OptionSourceInterface
{
    /** @var CmsPageCollectionFactory */
    private $cmsPageCollectionFactory;

    /** @var array|null */
    private $options;

    public function __construct(CmsPageCollectionFactory $cmsPageCollectionFactory)
    {
        $this->cmsPageCollectionFactory = $cmsPageCollectionFactory;
    }

    /**
     * Returns all active CMS pages as options.
     * Value = page identifier (e.g. "home") — used to match the layout handle on frontend.
     * Label = page title + identifier for clarity in admin.
     */
    public function toOptionArray(): array
    {
        if ($this->options !== null) {
            return $this->options;
        }

        $collection = $this->cmsPageCollectionFactory->create();
        $collection->addFieldToSelect(['page_id', 'title', 'identifier']);
        $collection->addFieldToFilter('is_active', 1);
        $collection->setOrder('title', 'ASC');

        $this->options = [];
        foreach ($collection as $page) {
            $this->options[] = [
                'value' => $page->getIdentifier(),
                'label' => $page->getTitle() . ' (' . $page->getIdentifier() . ')',
            ];
        }

        return $this->options;
    }
}
