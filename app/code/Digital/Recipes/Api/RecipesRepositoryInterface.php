<?php
namespace Digital\Recipes\Api;

use Digital\Recipes\Api\Data\RecipesInterface;

/**
 * Interface RecipesRepositoryInterface
 *
 */
interface RecipesRepositoryInterface
{
    /**
     * Get Recipes by Id
     *
     * @param string  $recipesId
     * @param boolean $force
     * @return null|RecipesInterface
     */
    public function get($recipesId, $force = false);

    /**
     * Delete Recipes
     *
     * @param RecipesInterface $recipes
     * @return boolean
     */
    public function delete(RecipesInterface $recipes);

    /**
     * Save Recipes
     *
     * @param RecipesInterface $recipes
     * @return RecipesInterface
     */
    public function save(RecipesInterface $recipes);
}
