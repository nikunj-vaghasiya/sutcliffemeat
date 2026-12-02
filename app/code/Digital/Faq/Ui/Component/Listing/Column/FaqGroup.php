<?php
namespace Digital\Faq\Ui\Component\Listing\Column;

use Digital\Faq\Model\ResourceModel\FaqGroup\CollectionFactory;
use Magento\Framework\Data\OptionSourceInterface;

class FaqGroup implements OptionSourceInterface
{
    /**
     * @var CollectionFactory
     */
    private $groupCollection;

    /**
     * FaqGroup constructor.
     *
     * @param CollectionFactory $groupCollection
     */
    public function __construct(
        CollectionFactory $groupCollection
    ) {
        $this->groupCollection = $groupCollection;
    }

    /**
     * Options getter
     *
     * @return array
     */
    public function toOptionArray()
    {
        $groupArr = [];
        $groups = $this->groupCollection->create();

        foreach ($groups as $group) {
            $groupArr[] = ['value' => $group->getFaqGroupId(), 'label' => __($group->getGroupname())];
        }

        return $groupArr;
    }
}
