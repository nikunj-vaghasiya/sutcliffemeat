<?php
namespace Digital\Meatcuts\Model;

class MeatcutsCuts extends \Magento\Framework\Model\AbstractModel implements \Magento\Framework\DataObject\IdentityInterface
{
	const ENTITY_ID = 'cuts_id';

	const CACHE_TAG = 'digital_Meatcuts_meatcuts_cuts';

	protected function _construct()
	{
		$this->_init(\Digital\Meatcuts\Model\ResourceModel\MeatcutsCuts::class);
	}

	/**
     * Get Identities
     *
     * @return array
     */
    public function getIdentities()
    {
        return [self::CACHE_TAG.'_'.$this->getId()];
    }
    /**
     * Get Id
     *
     * @return int|null
     */
    public function getId()
    {
        return parent::getData(self::ENTITY_ID);
    }
    /**
     * Set Id
     *
     * @param int $id
     * @return \Webkul\BlogManager\Model\Blog
     */
    public function setId($id)
    {
        return $this->setData(self::ENTITY_ID, $id);
    }
}