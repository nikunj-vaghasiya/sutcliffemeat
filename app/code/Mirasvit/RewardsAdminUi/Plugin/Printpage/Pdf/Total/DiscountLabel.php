<?php
/**
 * Mirasvit
 *
 * This source file is subject to the Mirasvit Software License, which is available at https://mirasvit.com/license/.
 * Do not edit or add to this file if you wish to upgrade the to newer versions in the future.
 * If you wish to customize this module for your needs.
 * Please refer to http://www.magentocommerce.com for more information.
 *
 * @category  Mirasvit
 * @package   mirasvit/module-rewards
 * @version   3.2.14
 * @copyright Copyright (C) 2025 Mirasvit (https://mirasvit.com/)
 */



namespace Mirasvit\RewardsAdminUi\Plugin\Printpage\Pdf\Total;

use Mirasvit\Rewards\Model\Config;
use Mirasvit\Rewards\Helper\Purchase as PurchaseHelper;
use Mirasvit\Rewards\Helper\Data as RewardsData;

class DiscountLabel
{
    private $config;

    private $purchaseHelper;

    private $rewardsData;

    public function __construct(
        Config         $config,
        PurchaseHelper $purchaseHelper,
        RewardsData    $rewardsData
    ) {

        $this->config         = $config;
        $this->purchaseHelper = $purchaseHelper;
        $this->rewardsData    = $rewardsData;
    }

    public function afterGetTotalsForDisplay($subject, $result): array
    {
        /** @var $subject \Magento\Sales\Model\Order\Pdf\Total\DefaultTotal */

        if (!$subject->getSource() instanceof \Magento\Sales\Model\Order\Invoice
        && !$subject->getSource() instanceof \Magento\Sales\Model\Order\Creditmemo) {
            return $result;
        }

        $purchase = $this->purchaseHelper->getByOrder($subject->getSource()->getOrder());
        if ($purchase && $purchase->getSpendAmount() > 0) {
            if ($subject->getTitleSourceField()) {
                $separator = '';
                if (abs($subject->getAmount()) != abs($purchase->getSpendAmount())) {
                    $separator = ', ';
                }
                $result[0]['label'] = str_replace(
                    ')', $separator . $this->rewardsData->getPointsName() . ')',
                    $result[0]['label']
                );
            }
        }

        return $result;
    }
}
