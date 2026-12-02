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


namespace Mirasvit\Rewards\Helper\Balance\Spend;

use Mirasvit\Rewards\Model\Config\Source\Spending\ApplyTax;
use Magento\ConfigurableProduct\Model\Product\Type\Configurable;
use Magento\Catalog\Model\ProductRepository;

class RuleQuoteSubtotalCalc
{
    private $validItems = [];

    private $rewardsBalance;

    private $config;

    private $taxConfig;

    private $roundService;

    private $shippingService;

    private $chargesCalc;

    private $productRepository;

    public function __construct(
        \Mirasvit\Rewards\Helper\Balance          $rewardsBalance,
        \Mirasvit\Rewards\Model\Config            $config,
        \Magento\Tax\Model\Config                 $taxConfig,
        \Mirasvit\Rewards\Service\ShippingService $shippingService,
        ChargesCalc                               $chargesCalc,
        \Mirasvit\Rewards\Service\RoundService    $roundService,
        ProductRepository                         $productRepository
    ) {
        $this->rewardsBalance    = $rewardsBalance;
        $this->config            = $config;
        $this->taxConfig         = $taxConfig;
        $this->shippingService   = $shippingService;
        $this->roundService      = $roundService;
        $this->chargesCalc       = $chargesCalc;
        $this->productRepository = $productRepository;
    }

    /**
     * If tax applied after discount
     *
     * @return bool
     */
    private function isApplyTaxAfterDiscount()
    {
        return $this->config->getGeneralApplyTaxAfterSpendingDiscount() == ApplyTax::APPLY_SPENDING_TAX_DEFAULT &&
            $this->taxConfig->applyTaxAfterDiscount() && !$this->taxConfig->priceIncludesTax();
    }

    /**
     * @param int $ruleId
     * @return void
     */
    public function unsetItemsForRule($ruleId)
    {
        unset($this->validItems[$ruleId]);
    }

    /**
     * Returns ids of items, which satisfy reward rules.
     *
     * @return array
     */
    public function getItemIds()
    {
        $itemPoints = [];
        foreach ($this->validItems as $items) {
            $itemPoints = array_merge($itemPoints, $items);
        }
        return array_unique($itemPoints);
    }

    /**
     * Calcs quote subtotal for the rule
     * @param \Magento\Quote\Model\Quote            $quote
     * @param \Mirasvit\Rewards\Model\Spending\Rule $rule
     *
     * @return float
     */
    public function getLimitedSubtotal($quote, $rule): float
    {
        $subtotal = 0;

        /** @var \Magento\Quote\Model\Quote\Item $item */
        foreach ($quote->getItemsCollection() as $item) {
            if ($this->shouldNotCalculate($item)) {
                continue;
            }
            /** @var \Magento\SalesRule\Model\Rule\Condition\Product\Combine $actions */
            $actions = $rule->getActions();
            if ($actions->validate($this->getProductByItem($item)) && $actions->validate($item)) {
                $itemSubtotal = $this->getItemSubtotal($item);
                $subtotal += $itemSubtotal;

                if ($itemSubtotal) {
                    $this->validItems[$rule->getId()][] = $item->getId();
                }
            }
        }
        $subtotal += $this->chargesCalc->getShippingAmount($quote);

        $subtotal = $this->chargesCalc->applyAdditionalCharges($quote, $subtotal);

        return $subtotal;
    }

    private function shouldNotCalculate($item): bool
    {
        return ($item->getParentItemId() && $item->getParentItem()->getProduct()->getTypeId() != 'bundle')
               || ($item->getProduct()->getTypeId() == 'bundle' && !$item->getParentItemId()
                   && $item->getProduct()->getPriceType() != \Magento\Bundle\Model\Product\Price::PRICE_TYPE_FIXED);
    }
    /**
     * @param \Magento\Quote\Model\Quote\Item $item
     * @return mixed
     */
    private function getProductByItem($item)
    {
        $product = $item->getProduct();
        $product->setProduct($product);
        if ($product->getTypeId() == Configurable::TYPE_CODE) {
            $children = [
                $product
            ];
            $product->setChildren($children);
        }

        return $this->productRepository->getById($product->getId())->setData($product->getData());
    }

    /**
     * @param \Magento\Quote\Model\Quote\Item $item
     * @return float
     */
    private function getItemSubtotal($item)
    {
        $priceIncludesTax = $this->config->getGeneralIsIncludeTaxSpending();
        // Spend Incl Tax = true
        if ($priceIncludesTax) {
            // ApplyTaxAfterDiscount = true
            $itemPrice = $item->getBaseRowTotalInclTax();

            if (!$this->taxConfig->discountTax($item->getStore()) && $this->isApplyTaxAfterDiscount()) {
                $itemPrice = $item->getBasePrice() * $item->getQty() - $item->getBaseDiscountAmount();
            }

            // for now we are ignore paying tax amount when isApplyTaxAfterDiscount = true
            if (!$this->isApplyTaxAfterDiscount()) {
                $itemPrice = $item->getBasePriceInclTax() * $item->getQty();
                // if item wasn't totally paid with coupon, we add tax amount
                if ($itemPrice != $item->getBaseDiscountAmount()) {
                    $itemPrice  = $item->getBaseRowTotal() + $item->getBaseTaxAmount();
                    $itemPrice += $item->getBaseDiscountTaxCompensationAmount();
                }
            }
        } else { // Spend Incl Tax = false
            $itemPrice = $item->getBasePrice() * $item->getQty() - $item->getBaseDiscountAmount();
        }
        if ($this->roundService->isFaonniRoundEnabled()) {
            return $this->roundService->faonniRound($itemPrice / $item->getQty()) * $item->getQty();
        } else {
            return $itemPrice;
        }
    }
}
