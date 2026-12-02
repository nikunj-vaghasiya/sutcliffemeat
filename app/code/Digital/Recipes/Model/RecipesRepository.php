<?php
namespace Digital\Recipes\Model;

use Digital\Recipes\Api\RecipesRepositoryInterface;
use Digital\Recipes\Api\Data\RecipesInterface;
use Digital\Recipes\Api\Data\RecipesInterfaceFactory;
use Digital\Recipes\Model\ResourceModel\Recipes as ResourceRecipes;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Exception\StateException;

class RecipesRepository implements RecipesRepositoryInterface
{
    /**
     * @var Recipes[]
     */
    protected $instances = [];

    /**
     * @var ResourceRecipes
     */
    private $resource;

    /**
     * @var RecipesInterfaceFactory
     */
    private $recipesFactory;

    /**
     * RecipesRepository constructor.
     *
     * @param ResourceRecipes         $resource
     * @param RecipesInterfaceFactory $recipesFactory
     */
    public function __construct(
        ResourceRecipes $resource,
        RecipesInterfaceFactory $recipesFactory
    ) {

        $this->resource = $resource;
        $this->recipesFactory = $recipesFactory;
    }

    /**
     * Get Recipes by Id
     *
     * @param string  $recipesId
     * @param boolean $force
     * @return null|RecipesInterface
     * @throws NoSuchEntityException
     */
    public function get($recipesId, $force = false)
    {
        $cacheKey = 'all';
        if (!isset($this->instances[$recipesId][$cacheKey]) || $force) {
            /** @var Recipes $recipes */
            $recipes = $this->recipesFactory->create();
            $recipes->load($recipesId);
            if (!$recipes->getId()) {
                throw NoSuchEntityException::singleField('id', $recipesId);
            }
            $this->instances[$recipesId][$cacheKey] = $recipes;
        }
        return $this->instances[$recipesId][$cacheKey];
    }

    /**
     * Delete Recipes
     *
     * @param Recipes|RecipesInterface $recipes
     * @return boolean
     * @throws StateException
     */
    public function delete(RecipesInterface $recipes)
    {
        try {
            $recipesId = $recipes->getId();
            $this->resource->delete($recipes);
        } catch (\Exception $e) {
            throw new StateException(
                __(
                    'Cannot delete category with id %1',
                    $recipes->getId()
                ),
                $e
            );
        }
        unset($this->instances[$recipesId]);

        return true;
    }

    /**
     * Save Recipes
     *
     * @param Recipes|RecipesInterface $recipes
     * @return RecipesInterface|null
     * @throws CouldNotSaveException
     * @throws NoSuchEntityException
     */
    public function save(RecipesInterface $recipes)
    {
        $existingData = $recipes->getData();

        if ($recipes->getId()) {
            $recipes = $this->get($recipes->getId());
        }
        $recipes->addData($existingData);
        try {
            $this->resource->save($recipes);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(
                __(
                    'Could not save recipes: %1',
                    $e->getMessage()
                ),
                $e
            );
        }
        unset($this->instances[$recipes->getId()]);
        return $this->get($recipes->getId());
    }
}
