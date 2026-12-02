<?php
namespace Digital\Faq\Api\Data;

interface FaqInterface
{
    /*@codingStandardsIgnoreStart*/
    const TITLE = 'title';
    const SORTORDER = 'sortorder';
    const FAQ_ID = 'faq_id';
    const CONTENT = 'content';
    const STATUS = 'status';
    /*@codingStandardsIgnoreEnd*/

    /**
     * Get faq_id
     *
     * @return int
     */
    public function getFaqId();

    /**
     * Set faq_id
     *
     * @param int $faqId
     * @return \Digital\Faq\Api\Data\FaqInterface
     */
    public function setFaqId($faqId);

    /**
     * Get title
     *
     * @return string|null
     */
    public function getTitle();

    /**
     * Set title
     *
     * @param string $title
     * @return \Digital\Faq\Api\Data\FaqInterface
     */
    public function setTitle($title);

    /**
     * Get content
     *
     * @return string|null
     */
    public function getContent();

    /**
     * Set content
     *
     * @param string $content
     * @return \Digital\Faq\Api\Data\FaqInterface
     */
    public function setContent($content);

    /**
     * Get sortorder
     *
     * @return string|null
     */
    public function getSortOrder();

    /**
     * Set sortorder
     *
     * @param string $sortOrder
     * @return \Digital\Faq\Api\Data\FaqInterface
     */
    public function setSortOrder($sortOrder);

    /**
     * Get status
     *
     * @return string|null
     */
    public function getStatus();

    /**
     * Set status
     *
     * @param string $status
     * @return \Digital\Faq\Api\Data\FaqInterface
     */
    public function setStatus($status);
}
