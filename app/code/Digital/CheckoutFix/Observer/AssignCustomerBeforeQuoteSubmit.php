<?php

namespace Digital\CheckoutFix\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Psr\Log\LoggerInterface;

class AssignCustomerBeforeQuoteSubmit implements ObserverInterface
{
    protected CustomerRepositoryInterface $customerRepository;
    protected LoggerInterface $logger;

    public function __construct(
        CustomerRepositoryInterface $customerRepository,
        LoggerInterface $logger
    ) {
        $this->customerRepository = $customerRepository;
        $this->logger = $logger;
    }

    public function execute(Observer $observer): void
    {
        try {
            $quote = $observer->getEvent()->getQuote();
            $order = $observer->getEvent()->getOrder();

            if (!$quote || !$order) {
                return;
            }

            // If already a customer quote/order, no need to change anything.
            if ($quote->getCustomerId() && !$quote->getCustomerIsGuest()) {
                return;
            }

            $email = $quote->getCustomerEmail();

            if (!$email && $quote->getBillingAddress()) {
                $email = $quote->getBillingAddress()->getEmail();
            }

            if (!$email) {
                $this->logger->info('CheckoutFix: No email found on quote.');
                return;
            }

            $websiteId = (int) $quote->getStore()->getWebsiteId();

            try {
                $customer = $this->customerRepository->get($email, $websiteId);
            } catch (NoSuchEntityException $e) {
                $this->logger->info(
                    'CheckoutFix: Customer does not exist before quote submit for email: ' . $email
                );
                return;
            }

            /**
             * Important:
             * Update quote before Magento converts/saves the order.
             */
            $quote->setCustomerId($customer->getId());
            $quote->setCustomerEmail($customer->getEmail());
            $quote->setCustomerIsGuest(false);
            $quote->setCheckoutMethod('register');
            $quote->setCustomerGroupId($customer->getGroupId());

            /**
             * Also update the order object before it is saved.
             */
            $order->setCustomerId($customer->getId());
            $order->setCustomerEmail($customer->getEmail());
            $order->setCustomerIsGuest(false);
            $order->setCustomerGroupId($customer->getGroupId());
            $order->setCustomerFirstname($customer->getFirstname());
            $order->setCustomerLastname($customer->getLastname());

            $this->logger->info(
                'CheckoutFix: Quote and order assigned to customer before submit. Order email: ' . $email
            );

        } catch (\Throwable $e) {
            $this->logger->critical(
                'CheckoutFix AssignCustomerBeforeQuoteSubmit Error: ' . $e->getMessage()
            );
        }
    }
}