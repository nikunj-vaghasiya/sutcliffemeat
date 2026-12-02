<?php
namespace Digital\Suppliers\Api\Data;

/**
 * Interface Suppliers
 *
 */
interface SuppliersInterface
{
    /* @codingStandardsIgnoreStart */

    const CACHE_TAG = 'digital_suppliers';

    const BANNER_ID = 'suppliers_id';

    const TITLE = 'title';

    const STATUS = 'status';

    const BANNER_URL = 'suppliers_url';

    const DESCRIPTION = 'description';

    const IMAGE_DESKTOP = 'image_desktop';

    /* @codingStandardsIgnoreEnd */

    /**
     * Get Suppliers Id
     *
     * @return string|null
     * @since 1.0.0
     */
    public function getId();

    /**
     * Get Title
     *
     * @return string|null
     * @since 1.0.0
     */
    public function getTitle();

    /**
     * Set Title
     *
     * @param string $title
     *
     * @return $this
     * @since 1.0.0
     */
    public function setTitle($title);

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
     * Get Suppliers Url
     *
     * @return string|null
     * @since 1.0.0
     */
    public function getSuppliersUrl();

    /**
     * Set Suppliers Url
     *
     * @param string $url
     *
     * @return $this
     * @since 1.0.0
     */
    public function setSuppliersUrl($url);

    /**
     * Get Supplierses Description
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
