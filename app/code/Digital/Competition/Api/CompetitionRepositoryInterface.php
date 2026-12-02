<?php
namespace Digital\Competition\Api;

use Digital\Competition\Api\Data\CompetitionInterface;

/**
 * Interface CompetitionRepositoryInterface
 *
 */
interface CompetitionRepositoryInterface
{
    /**
     * Get Competition by Id
     *
     * @param string  $competitionId
     * @param boolean $force
     * @return null|CompetitionInterface
     */
    public function get($competitionId, $force = false);

    /**
     * Delete Competition
     *
     * @param CompetitionInterface $competition
     * @return boolean
     */
    public function delete(CompetitionInterface $competition);

    /**
     * Save Competition
     *
     * @param CompetitionInterface $competition
     * @return CompetitionInterface
     */
    public function save(CompetitionInterface $competition);
}
