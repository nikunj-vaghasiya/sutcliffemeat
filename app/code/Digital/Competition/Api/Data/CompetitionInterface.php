<?php
namespace Digital\Competition\Api\Data;

/**
 * Interface Competition
 *
 */
interface CompetitionInterface
{
    /* @codingStandardsIgnoreStart */

    const CACHE_TAG = 'digital_competition';

    const BANNER_ID = 'competition_id';

    const TITLE = 'title';

    const STATUS = 'status';

    const BANNER_URL = 'competition_url';

    const DESCRIPTION = 'description';

    const IMAGE = 'image';

    /* @codingStandardsIgnoreEnd */

    /**
     * Get Competition Id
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
     * Get Competition Url
     *
     * @return string|null
     * @since 1.0.0
     */
    public function getCompetitionUrl();

    /**
     * Set Competition Url
     *
     * @param string $url
     *
     * @return $this
     * @since 1.0.0
     */
    public function setCompetitionUrl($url);

    /**
     * Get Competition Description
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
