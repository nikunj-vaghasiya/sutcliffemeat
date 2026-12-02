<?php
namespace Digital\Popup\Api;

use Digital\Popup\Api\Data\PopupInterface;

/**
 * Interface PopupRepositoryInterface
 *
 */
interface PopupRepositoryInterface
{
    /**
     * Get Popup by Id
     *
     * @param string  $popupId
     * @param boolean $force
     * @return null|PopupInterface
     */
    public function get($popupId, $force = false);

    /**
     * Delete Popup
     *
     * @param PopupInterface $popup
     * @return boolean
     */
    public function delete(PopupInterface $popup);

    /**
     * Save Popup
     *
     * @param PopupInterface $popup
     * @return PopupInterface
     */
    public function save(PopupInterface $popup);
}
