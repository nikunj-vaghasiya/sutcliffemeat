<?php
namespace Digital\Suppliers\Api;

use Digital\Suppliers\Api\Data\SuppliersInterface;

/**
 * Interface SuppliersRepositoryInterface
 *
 */
interface SuppliersRepositoryInterface
{
    /**
     * Get Suppliers by Id
     *
     * @param string  $suppliersId
     * @param boolean $force
     * @return null|SuppliersInterface
     */
    public function get($suppliersId, $force = false);

    /**
     * Delete Suppliers
     *
     * @param SuppliersInterface $suppliers
     * @return boolean
     */
    public function delete(SuppliersInterface $suppliers);

    /**
     * Save Suppliers
     *
     * @param SuppliersInterface $suppliers
     * @return SuppliersInterface
     */
    public function save(SuppliersInterface $suppliers);
}
