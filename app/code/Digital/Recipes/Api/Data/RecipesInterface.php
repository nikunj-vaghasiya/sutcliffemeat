<?php
namespace Digital\Recipes\Api\Data;

/**
 * Interface Recipes
 *
 */
interface RecipesInterface
{
    /* @codingStandardsIgnoreStart */

    const CACHE_TAG = 'digital_recipes';

    const BANNER_ID = 'recipes_id';

    const TITLE = 'title';

    const STATUS = 'status';

    const BANNER_URL = 'recipes_url';

    const DESCRIPTION = 'description';

    const IMAGE_DESKTOP = 'image_desktop';

    /* @codingStandardsIgnoreEnd */

    /**
     * Get Recipes Id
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
     * Get Recipes Url
     *
     * @return string|null
     * @since 1.0.0
     */
    public function getRecipesUrl();

    /**
     * Set Recipes Url
     *
     * @param string $url
     *
     * @return $this
     * @since 1.0.0
     */
    public function setRecipesUrl($url);

    /**
     * Get Recipeses Description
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
