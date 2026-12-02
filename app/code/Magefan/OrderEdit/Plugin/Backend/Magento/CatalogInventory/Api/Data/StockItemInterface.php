<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */
declare(strict_types=1);

namespace Magefan\OrderEdit\Plugin\Backend\Magento\CatalogInventory\Api\Data;

use Magento\CatalogInventory\Api\Data\StockItemInterface as Subject;
use Magefan\OrderEdit\Model\Config;

class StockItemInterface
{
    /**
     * @var Config
     */
    private $config;

    /**
     * @param Config $config
     */
    public function __construct(Config $config)
    {
        $this->config = $config;
    }

    /**
     * When backItemQty is called during order edit for an out-of-stock product,
     * Magento's updateStockStatus() would flip the product back to in-stock because
     * the restored qty exceeds minQty. This plugin prevents that by returning a
     * minQty value above the current qty, so the out-of-stock status is preserved.
     *
     * @param Subject $subject
     * @param $result
     * @return mixed
     */
    public function afterGetMinQty(Subject $subject, $result)
    {
        if (!$this->config->preserveOutOfStockStatus()) {
            return $result;
        }

        $bt = \Magento\Framework\Debug::backtrace(true, true, false);

        if (
            false !== strpos($bt, 'Magefan\OrderEdit\Model\Order\UpdateOrderItems')
            && false !== strpos($bt, 'backItemQty()')
        ) {
            return $subject->getQty() + 1;
        }

        return $result;
    }
}
