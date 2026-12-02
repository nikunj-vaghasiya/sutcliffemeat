<?php
namespace Digital\Popup\Api\Data;

/**
 * Interface Popup
 *
 */
interface PopupInterface
{
    /* @codingStandardsIgnoreStart */

    const CACHE_TAG = 'digital_popup';

    const POPUP_ID = 'popup_id';

    const STATUS = 'status';

    const DESCRIPTION = 'description';

    const IMAGE_DESKTOP = 'image_desktop';

    /* @codingStandardsIgnoreEnd */

    /**
     * Get Popup Id
     *
     * @return string|null
     * @since 1.0.0
     */
    public function getId();

    /**
     * Get Status
     *
     * @return boolean
     * @since 1.0.0
     */
    public function getStatus();

    /**
     * Set Status
     *
     * @param integer|boolean $status
     *
     * @return $this
     * @since 1.0.0
     */
    public function setStatus($status);

    /**
     * Get Popup Description
     *
     * @return string|null
     * @since 1.0.0
     */
    public function getDescription();

    /**
     * Set Description
     *
     * @param string $description
     *
     * @return $this
     * @since 1.0.0
     */
    public function setDescription($description);

    public function getImageDesktopUrl();

    /**
     * Set Image Desktop
     *
     * @param string $imageName
     *
     * @return $this
     * @since 1.0.0
     */
    public function setImageDesktop($imageName);

}
