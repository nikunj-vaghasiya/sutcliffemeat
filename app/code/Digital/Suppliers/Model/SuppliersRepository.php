<?php
namespace Digital\Suppliers\Model;

use Digital\Suppliers\Api\SuppliersRepositoryInterface;
use Digital\Suppliers\Api\Data\SuppliersInterface;
use Digital\Suppliers\Api\Data\SuppliersInterfaceFactory;
use Digital\Suppliers\Model\ResourceModel\Suppliers as ResourceSuppliers;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Exception\StateException;

class SuppliersRepository implements SuppliersRepositoryInterface
{
    /**
     * @var Suppliers[]
     */
    protected $instances = [];

    /**
     * @var ResourceSuppliers
     */
    private $resource;

    /**
     * @var SuppliersInterfaceFactory
     */
    private $suppliersFactory;

    /**
     * SuppliersRepository constructor.
     *
     * @param ResourceSuppliers         $resource
     * @param SuppliersInterfaceFactory $suppliersFactory
     */
    public function __construct(
        ResourceSuppliers $resource,
        SuppliersInterfaceFactory $suppliersFactory
    ) {

        $this->resource = $resource;
        $this->suppliersFactory = $suppliersFactory;
    }

    /**
     * Get Suppliers by Id
     *
     * @param string  $suppliersId
     * @param boolean $force
     * @return null|SuppliersInterface
     * @throws NoSuchEntityException
     */
    public function get($suppliersId, $force = false)
    {
        $cacheKey = 'all';
        if (!isset($this->instances[$suppliersId][$cacheKey]) || $force) {
            /** @var Suppliers $suppliers */
            $suppliers = $this->suppliersFactory->create();
            $suppliers->load($suppliersId);
            if (!$suppliers->getId()) {
                throw NoSuchEntityException::singleField('id', $suppliersId);
            }
            $this->instances[$suppliersId][$cacheKey] = $suppliers;
        }
        return $this->instances[$suppliersId][$cacheKey];
    }

    /**
     * Delete Suppliers
     *
     * @param Suppliers|SuppliersInterface $suppliers
     * @return boolean
     * @throws StateException
     */
    public function delete(SuppliersInterface $suppliers)
    {
        try {
            $suppliersId = $suppliers->getId();
            $this->resource->delete($suppliers);
        } catch (\Exception $e) {
            throw new StateException(
                __(
                    'Cannot delete category with id %1',
                    $suppliers->getId()
                ),
                $e
            );
        }
        unset($this->instances[$suppliersId]);

        return true;
    }

    /**
     * Save Suppliers
     *
     * @param Suppliers|SuppliersInterface $suppliers
     * @return SuppliersInterface|null
     * @throws CouldNotSaveException
     * @throws NoSuchEntityException
     */
    public function save(SuppliersInterface $suppliers)
    {
        $existingData = $suppliers->getData();

        if ($suppliers->getId()) {
            $suppliers = $this->get($suppliers->getId());
        }
        $suppliers->addData($existingData);
        try {
            $this->resource->save($suppliers);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(
                __(
                    'Could not save suppliers: %1',
                    $e->getMessage()
                ),
                $e
            );
        }
        unset($this->instances[$suppliers->getId()]);
        return $this->get($suppliers->getId());
    }
}
