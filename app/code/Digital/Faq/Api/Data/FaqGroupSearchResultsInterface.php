<?php
namespace Digital\Faq\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

interface FaqGroupSearchResultsInterface extends SearchResultsInterface
{
    /**
     * Get FaqGroup list.
     *
     * @return \Digital\Faq\Api\Data\FaqGroupInterface[]
     */
    public function getItems();

    /**
     * Set FaqGroup list.
     *
     * @param \Digital\Faq\Api\Data\FaqGroupInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}
