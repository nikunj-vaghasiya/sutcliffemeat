<?php
namespace Digital\Faq\Model;

use Digital\Faq\Api\Data\FaqGroupInterface;
use Digital\Faq\Model\ResourceModel\FaqGroup as FaqGroupResourceModel;
use Magento\Framework\Model\AbstractModel;

class FaqGroup extends AbstractModel implements FaqGroupInterface
{
    /**
     * Construct Data
     *
     * @return void
     */
    public function _construct()
    {
        $this->_init(FaqGroupResourceModel::class);
    }

    /**
     * Get FaqGroupId
     *
     * @inheridoc
     */
    public function getFaqGroupId()
    {
        return $this->getData(self::FAQGROUP_ID);
    }

    /**
     * Set FaqGroupId
     *
     * @param int $faqGroupId
     * @inheridoc
     */
    public function setFaqGroupId($faqGroupId)
    {
        return $this->setData(self::FAQGROUP_ID, $faqGroupId);
    }

    /**
     * Get GroupName
     *
     * @inheridoc
     */
    public function getGroupName()
    {
        return $this->getData(self::GROUPNAME);
    }

    /**
     * Set GroupName
     *
     * @param string $groupName
     * @inheridoc
     */
    public function setGroupName($groupName)
    {
        return $this->setData(self::GROUPNAME, $groupName);
    }

    /**
     * Get Icon
     *
     * @inheridoc
     */
    public function getIcon()
    {
        return $this->getData(self::ICON);
    }

    /**
     * Set Icon
     *
     * @param string $icon
     * @inheridoc
     */
    public function setIcon($icon)
    {
        return $this->setData(self::ICON, $icon);
    }

    /**
     * Get FaqIds
     *
     * @inheridoc
     */
    public function getFaqIds()
    {
        return $this->getData(self::FAQIDS);
    }

    /**
     * Set FaqIds
     *
     * @param int $faqIds
     * @inheridoc
     */
    public function setFaqIds($faqIds)
    {
        return $this->setData(self::FAQIDS, $faqIds);
    }

    /**
     * Get SortOrder
     *
     * @inheridoc
     */
    public function getSortOrder()
    {
        return $this->getData(self::SORTORDER);
    }

    /**
     * Set SortOrder
     *
     * @param int $sortOrder
     * @inheridoc
     */
    public function setSortOrder($sortOrder)
    {
        return $this->setData(self::SORTORDER, $sortOrder);
    }

    /**
     * Get Status
     *
     * @inheridoc
     */
    public function getStatus()
    {
        return $this->getData(self::STATUS);
    }

    /**
     * Set Status
     *
     * @param string $status
     * @inheridoc
     */
    public function setStatus($status)
    {
        return $this->setData(self::STATUS, $status);
    }

    /**
     * Return unique ID(s) for each object in system
     *
     * @return string[]
     */
    public function getIdentities()
    {
        $identities = [
            self::CACHE_TAG . '_' . $this->getId(),
        ];

        if (!$this->getId() || $this->isDeleted()) {
            $identities[] = self::CACHE_TAG;
        }

        return array_unique($identities);
    }

    /**
     * Set Check Identifier
     *
     * @param string $identifier
     * @param string $storeId
     * @inheridoc
     */
    public function checkIdentifier($identifier, $storeId)
    {
        return $this->_getResource()->checkIdentifier($identifier, $storeId);
    }

    /**
     * Receive page store ids
     *
     * @return int[]
     */
    public function getStores()
    {
        return $this->hasData('stores') ? $this->getData('stores') : (array) $this->getData('store_id');
    }
}
