<?php
namespace Digital\Faq\Api\Data;

interface FaqGroupInterface
{
    /*@codingStandardsIgnoreStart*/
    const GROUPNAME = 'groupname';
    const FAQIDS = 'faqids';
    const FAQGROUP_ID = 'faqgroup_id';
    const ICON = 'icon';
    const SORTORDER = 'sortorder';
    const STATUS = 'status';
    /*@codingStandardsIgnoreEnd*/

    /**
     * Get faqgroup_id
     *
     * @return int
     */
    public function getFaqGroupId();

    /**
     * Set faqgroup_id
     *
     * @param int $faqGroupId
     * @return \Digital\Faq\Api\Data\FaqGroupInterface
     */
    public function setFaqGroupId($faqGroupId);

    /**
     * Get groupname
     *
     * @return int|null
     */
    public function getGroupName();

    /**
     * Set groupname
     *
     * @param string $groupName
     * @return \Digital\Faq\Api\Data\FaqGroupInterface
     */
    public function setGroupName($groupName);

    /**
     * Get icon
     *
     * @return string|null
     */
    public function getIcon();

    /**
     * Set icon
     *
     * @param string $icon
     * @return \Digital\Faq\Api\Data\FaqGroupInterface
     */
    public function setIcon($icon);

    /**
     * Get faq ids
     *
     * @return string|null
     */
    public function getFaqIds();

    /**
     * Set faq ids
     *
     * @param string $faqIds
     * @return \Digital\Faq\Api\Data\FaqGroupInterface
     */
    public function setFaqIds($faqIds);

    /**
     * Get sort order
     *
     * @return string|null
     */
    public function getSortOrder();

    /**
     * Set sort order
     *
     * @param int $sortOrder
     * @return \Digital\Faq\Api\Data\FaqGroupInterface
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
     * @return \Digital\Faq\Api\Data\FaqGroupInterface
     */
    public function setStatus($status);
}
