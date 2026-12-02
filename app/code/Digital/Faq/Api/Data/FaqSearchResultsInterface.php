<?php
namespace Digital\Faq\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

interface FaqSearchResultsInterface extends SearchResultsInterface
{
    /**
     * Get Faq list.
     *
     * @return \Digital\Faq\Api\Data\FaqInterface[]
     */
    public function getItems();

    /**
     * Set title list.
     *
     * @param \Digital\Faq\Api\Data\FaqInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}
