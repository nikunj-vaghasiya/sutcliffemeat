<?php
namespace Digital\Popup\Model;

use Digital\Popup\Api\PopupRepositoryInterface;
use Digital\Popup\Api\Data\PopupInterface;
use Digital\Popup\Api\Data\PopupInterfaceFactory;
use Digital\Popup\Model\ResourceModel\Popup as ResourcePopup;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Exception\StateException;

class PopupRepository implements PopupRepositoryInterface
{
    /**
     * @var Popup[]
     */
    protected $instances = [];

    /**
     * @var ResourcePopup
     */
    private $resource;

    /**
     * @var PopupInterfaceFactory
     */
    private $popupFactory;

    /**
     * PopupRepository constructor.
     *
     * @param ResourcePopup         $resource
     * @param PopupInterfaceFactory $popupFactory
     */
    public function __construct(
        ResourcePopup $resource,
        PopupInterfaceFactory $popupFactory
    ) {

        $this->resource = $resource;
        $this->popupFactory = $popupFactory;
    }

    /**
     * Get Popup by Id
     *
     * @param string  $popupId
     * @param boolean $force
     * @return null|PopupInterface
     * @throws NoSuchEntityException
     */
    public function get($popupId, $force = false)
    {
        $cacheKey = 'all';
        if (!isset($this->instances[$popupId][$cacheKey]) || $force) {
            /** @var Popup $popup */
            $popup = $this->popupFactory->create();
            $popup->load($popupId);
            if (!$popup->getId()) {
                throw NoSuchEntityException::singleField('id', $popupId);
            }
            $this->instances[$popupId][$cacheKey] = $popup;
        }
        return $this->instances[$popupId][$cacheKey];
    }

    /**
     * Delete Popup
     *
     * @param Popup|PopupInterface $popup
     * @return boolean
     * @throws StateException
     */
    public function delete(PopupInterface $popup)
    {
        try {
            $popupId = $popup->getId();
            $this->resource->delete($popup);
        } catch (\Exception $e) {
            throw new StateException(
                __(
                    'Cannot delete category with id %1',
                    $popup->getId()
                ),
                $e
            );
        }
        unset($this->instances[$popupId]);

        return true;
    }

    /**
     * Save Popup
     *
     * @param Popup|PopupInterface $popup
     * @return PopupInterface|null
     * @throws CouldNotSaveException
     * @throws NoSuchEntityException
     */
    public function save(PopupInterface $popup)
    {
        $existingData = $popup->getData();

        if ($popup->getId()) {
            $popup = $this->get($popup->getId());
        }
        $popup->addData($existingData);
        try {
            $this->resource->save($popup);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(
                __(
                    'Could not save popup: %1',
                    $e->getMessage()
                ),
                $e
            );
        }
        unset($this->instances[$popup->getId()]);
        return $this->get($popup->getId());
    }
}
