<?php
namespace Digital\Faq\Ui\Component\Listing\Column;

use Digital\Faq\Model\ResourceModel\Faq\CollectionFactory;
use Magento\Framework\Data\OptionSourceInterface;

class FaqIds implements OptionSourceInterface
{
    /**
     * @var CollectionFactory
     */
    private $faqCollection;

    /**
     * FaqIds constructor.
     *
     * @param CollectionFactory $faqCollection
     */
    public function __construct(
        CollectionFactory $faqCollection
    ) {
        $this->faqCollection = $faqCollection;
    }

    /**
     * Options getter
     *
     * @return array
     */
    public function toOptionArray()
    {
        $faqArr = [];
        $faqs = $this->faqCollection->create();

        foreach ($faqs as $faq) {
            $faqArr[] = ['value' => $faq->getFaqId(), 'label' => __($faq->getTitle())];
        }

        return $faqArr;
    }
}
