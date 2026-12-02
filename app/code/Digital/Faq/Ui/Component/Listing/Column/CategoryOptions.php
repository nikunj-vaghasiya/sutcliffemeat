<?php
namespace Digital\Faq\Ui\Component\Listing\Column;

use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Framework\Data\OptionSourceInterface;

class CategoryOptions implements OptionSourceInterface
{
    /** @var CategoryCollectionFactory */
    private $categoryCollectionFactory;

    /** @var array|null */
    private $options;

    public function __construct(CategoryCollectionFactory $categoryCollectionFactory)
    {
        $this->categoryCollectionFactory = $categoryCollectionFactory;
    }

    /**
     * Returns all active categories (level > 1) as options.
     * Value = category_id — used with FIND_IN_SET on the frontend.
     * Label is indented by depth so nesting is visible in admin.
     */
    public function toOptionArray(): array
    {
        if ($this->options !== null) {
            return $this->options;
        }

        $collection = $this->categoryCollectionFactory->create();
        $collection->addAttributeToSelect(['name', 'level', 'is_active'])
                   ->addAttributeToFilter('is_active', 1)
                   ->addAttributeToFilter('level', ['gt' => 1])
                   ->addAttributeToSort('path', 'ASC');

        $this->options = [];
        foreach ($collection as $category) {
            $indent = str_repeat('— ', max(0, $category->getLevel() - 2));
            $this->options[] = [
                'value' => (string) $category->getId(),
                'label' => $indent . $category->getName() . ' (ID: ' . $category->getId() . ')',
            ];
        }

        return $this->options;
    }
}
