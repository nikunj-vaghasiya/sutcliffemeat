<?php
namespace Digital\Faq\Api;

interface FaqRepositoryInterface
{
    /**
     * Save Faq
     *
     * @param \Digital\Faq\Api\Data\FaqInterface $faq
     * @return \Digital\Faq\Api\Data\FaqInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function save(\Digital\Faq\Api\Data\FaqInterface $faq);

    /**
     * Retrieve Faq
     *
     * @param int $faqId
     * @return \Digital\Faq\Api\Data\FaqInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getById($faqId);

    /**
     * Retrieve Faq matching the specified criteria.
     *
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \Digital\Faq\Api\Data\FaqSearchResultsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
    );

    /**
     * Delete Faq
     *
     * @param \Digital\Faq\Api\Data\FaqInterface $faq
     * @return bool true on success
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(\Digital\Faq\Api\Data\FaqInterface $faq);

    /**
     * Delete Faq by ID
     *
     * @param int $faqId
     * @return bool true on success
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function deleteById($faqId);
}
