<?php
namespace Digital\Dynamicsuburb\Plugin;

use Magento\Checkout\Api\PaymentInformationManagementInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Quote\Api\Data\PaymentInterface;
use Magento\Quote\Api\Data\AddressInterface;

class PlaceOrderValidationCheck
{
    public function beforeSavePaymentInformationAndPlaceOrder(
        PaymentInformationManagementInterface $subject,
        $cartId,
        PaymentInterface $paymentMethod,
        AddressInterface $billingAddress = null
    ) {
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/PlaceOrderValidationCheck.log');
        $logger = new \Zend_Log();
        $logger->addWriter($writer);
        $logger->info('=============================');
        $logger->info('PlaceOrderValidationCheck triggered');
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $cart = $objectManager->get('Magento\Checkout\Model\Cart');
        $quote = $cart->getQuote();

        $shippingMethod = $quote->getShippingAddress()->getShippingMethod();
        $logger->info('Shipping Method Code: ' . ($shippingMethod ?: 'N/A'));

        $customer = $quote->getCustomer();

        $customerId = $customer->getId();
        $customerEmail = $customer->getEmail();
        $customerName = trim(($customer->getFirstname() ?: '') . ' ' . ($customer->getLastname() ?: ''));

        $logger->info("Customer Type: " . ($customerId ? "Logged-in" : "Guest"));
        $logger->info("Customer ID: " . ($customerId ?: "N/A"));
        $logger->info("Customer Name: " . ($customerName ?: "N/A"));
        $logger->info("Customer Email: " . ($customerEmail ?: "N/A"));

        // ==========================
        // Payment Method Logging
        // ==========================
        $paymentCode = $paymentMethod->getMethod();
        $logger->info("Payment Method Selected: " . ($paymentCode ?: "N/A"));

        if (!$quote->isVirtual() && !$shippingMethod) {
            $logger->info('Shipping Method not found: ' . ($shippingMethod ?: 'N/A'));
            throw new LocalizedException(
                __("Please select a shipping method before placing your order.")
            );
        }
    }
}
