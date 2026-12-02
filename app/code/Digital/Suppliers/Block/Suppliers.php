<?php
namespace Digital\Suppliers\Block;

use Digital\Base\Helper\Data as baseHelper;
use Digital\Suppliers\Block\AbstractSuppliers;
use Digital\Suppliers\Helper\Data as suppliersHelper;
use Digital\Suppliers\Model\ResourceModel\Suppliers\CollectionFactory as SuppliersCollectionFactory;
use Magento\Framework\View\Element\Template as Template;

class Suppliers extends AbstractSuppliers
{
    /**
     * Slider constructor.
     *
     * @param Template\Context        $context
     * @param SuppliersCollectionFactory  $suppliersCollectionFactory
     * @param Basehelper              $baseHelper
     * @param Suppliershelper               $suppliersHelper
     * @param array                   $data
     */

    /* @codingStandardsIgnoreStart */
    public function __construct(
        Template\Context $context,
        SuppliersCollectionFactory $suppliersCollectionFactory,
        baseHelper $baseHelper,
        suppliersHelper $suppliersHelper,
        array $data = []
    ) {
        parent::__construct(
            $context,
            $suppliersCollectionFactory,
            $baseHelper,
            $suppliersHelper,
            $data
        );
    }
    /* @codingStandardsIgnoreEnd */
}
