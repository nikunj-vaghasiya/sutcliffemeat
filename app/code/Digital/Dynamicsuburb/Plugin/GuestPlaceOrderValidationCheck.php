<?php
namespace Digital\Dynamicsuburb\Plugin;

use Magento\Checkout\Api\GuestPaymentInformationManagementInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Quote\Api\Data\PaymentInterface;
use Magento\Quote\Api\Data\AddressInterface;

class GuestPlaceOrderValidationCheck
{
    public function beforeSavePaymentInformationAndPlaceOrder(
        GuestPaymentInformationManagementInterface $subject,
        $cartId,
        $email,
        PaymentInterface $paymentMethod,
        AddressInterface $billingAddress = null
    ) {
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/PlaceOrderValidationCheck.log');
        $logger = new \Zend_Log();
        $logger->addWriter($writer);

        $logger->info('=============================');
        $logger->info('Guest PlaceOrderValidationCheck triggered');

        // Log guest email
        $logger->info('Guest Email: ' . $email);

        // Log payment method
        $logger->info('Payment Method: ' . $paymentMethod->getMethod());

        // Get quote
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $quoteIdMaskFactory = $objectManager->get(\Magento\Quote\Model\QuoteIdMaskFactory::class);
        $mask = $quoteIdMaskFactory->create()->load($cartId, 'masked_id');
        $quoteId = $mask->getQuoteId();

        if (!$quoteId) {
            $logger->info("ERROR: Masked ID failed for: " . $cartId);
            throw new LocalizedException(__("Unable to load your cart. Please refresh."));
        }


        $quoteFactory = $objectManager->get(\Magento\Quote\Model\QuoteFactory::class);
        $quote = $quoteFactory->create()->load($quoteId);

        // Logs
        $logger->info("Quote ID: " . $quoteId);
        $logger->info("Payment Method: " . $paymentMethod->getMethod());

        $shippingMethod = $quote->getShippingAddress()->getShippingMethod();
        $logger->info("Shipping Method: " . ($shippingMethod ?: 'NONE'));

        // Validation block
        if (!$quote->isVirtual() && !$shippingMethod) {
            $logger->info('❌ Shipping Method Missing for Guest');
            throw new LocalizedException(
                __("Please select a shipping method before placing your order.")
            );
        }

        $logger->info('Validation Passed for Guest Checkout');
    }
}
