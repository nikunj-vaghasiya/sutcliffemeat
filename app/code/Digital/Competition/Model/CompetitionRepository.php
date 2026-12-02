<?php
namespace Digital\Competition\Model;

use Digital\Competition\Api\CompetitionRepositoryInterface;
use Digital\Competition\Api\Data\CompetitionInterface;
use Digital\Competition\Api\Data\CompetitionInterfaceFactory;
use Digital\Competition\Model\ResourceModel\Competition as ResourceCompetition;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Exception\StateException;

class CompetitionRepository implements CompetitionRepositoryInterface
{
    /**
     * @var Competition[]
     */
    protected $instances = [];

    /**
     * @var ResourceCompetition
     */
    private $resource;

    /**
     * @var CompetitionInterfaceFactory
     */
    private $competitionFactory;

    /**
     * CompetitionRepository constructor.
     *
     * @param ResourceCompetition         $resource
     * @param CompetitionInterfaceFactory $competitionFactory
     */
    public function __construct(
        ResourceCompetition $resource,
        CompetitionInterfaceFactory $competitionFactory
    ) {

        $this->resource = $resource;
        $this->competitionFactory = $competitionFactory;
    }

    /**
     * Get Competition by Id
     *
     * @param string  $competitionId
     * @param boolean $force
     * @return null|CompetitionInterface
     * @throws NoSuchEntityException
     */
    public function get($competitionId, $force = false)
    {
        $cacheKey = 'all';
        if (!isset($this->instances[$competitionId][$cacheKey]) || $force) {
            /** @var Competition $competition */
            $competition = $this->competitionFactory->create();
            $competition->load($competitionId);
            if (!$competition->getId()) {
                throw NoSuchEntityException::singleField('id', $competitionId);
            }
            $this->instances[$competitionId][$cacheKey] = $competition;
        }
        return $this->instances[$competitionId][$cacheKey];
    }

    /**
     * Delete Competition
     *
     * @param Competition|CompetitionInterface $competition
     * @return boolean
     * @throws StateException
     */
    public function delete(CompetitionInterface $competition)
    {
        try {
            $competitionId = $competition->getId();
            $this->resource->delete($competition);
        } catch (\Exception $e) {
            throw new StateException(
                __(
                    'Cannot delete category with id %1',
                    $competition->getId()
                ),
                $e
            );
        }
        unset($this->instances[$competitionId]);

        return true;
    }

    /**
     * Save Competition
     *
     * @param Competition|CompetitionInterface $competition
     * @return CompetitionInterface|null
     * @throws CouldNotSaveException
     * @throws NoSuchEntityException
     */
    public function save(CompetitionInterface $competition)
    {
        $existingData = $competition->getData();

        if ($competition->getId()) {
            $competition = $this->get($competition->getId());
        }
        $competition->addData($existingData);
        try {
            $this->resource->save($competition);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(
                __(
                    'Could not save competition: %1',
                    $e->getMessage()
                ),
                $e
            );
        }
        unset($this->instances[$competition->getId()]);
        return $this->get($competition->getId());
    }
}
