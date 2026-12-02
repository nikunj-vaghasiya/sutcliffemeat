<?php

namespace Digital\CheckoutFix\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory;
use Digital\CheckoutFix\Logger\Logger;

class LinkOrderToCustomer implements ObserverInterface
{
    /**
     * @var CustomerRepositoryInterface
     */
    protected $customerRepository;

    /**
     * @var OrderRepositoryInterface
     */
    protected $orderRepository;

    /**
     * @var CollectionFactory
     */
    protected $orderCollectionFactory;

    /**
     * @var Logger
     */
    protected $logger;

    /**
     * @param CustomerRepositoryInterface $customerRepository
     * @param OrderRepositoryInterface $orderRepository
     * @param CollectionFactory $orderCollectionFactory
     * @param Logger $logger
     */
    public function __construct(
        CustomerRepositoryInterface $customerRepository,
        OrderRepositoryInterface $orderRepository,
        CollectionFactory $orderCollectionFactory,
        Logger $logger
    ) {
        $this->customerRepository = $customerRepository;
        $this->orderRepository = $orderRepository;
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->logger = $logger;
    }

    /**
     * Execute observer
     *
     * Supports both:
     * - customer_register_success
     * - checkout_submit_all_after
     *
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
        try {

            $event = $observer->getEvent();

            /**
             * --------------------------------------------------
             * EVENT 1 : customer_register_success
             * --------------------------------------------------
             */
            if ($event->getCustomer()) {

                $customer = $event->getCustomer();

                if (!$customer || !$customer->getId()) {
                    return;
                }

                $email = $customer->getEmail();

                $this->logger->info(
                    'CheckoutFix:Register Event Triggered | Customer ID: '
                    . $customer->getId()
                    . ' | Email: '
                    . $email
                );

                if (!$email) {
                    return;
                }

                // Find recent guest order
                $collection = $this->orderCollectionFactory->create();

                $collection->addFieldToFilter('customer_email', $email)
                    ->addFieldToFilter('customer_is_guest', 1)
                    ->addFieldToFilter('created_at', [
                        'gteq' => date('Y-m-d H:i:s', time() - 300)
                    ])
                    ->setOrder('created_at', 'DESC')
                    ->setPageSize(1);

                $this->logger->info(
                    'CheckoutFix:Register Matching Orders Count: '
                    . $collection->getSize()
                );

                foreach ($collection as $order) {

                    $this->linkOrder($order, $customer);
                }

                return;
            }

            /**
             * --------------------------------------------------
             * EVENT 2 : checkout_submit_all_after
             * --------------------------------------------------
             */
            if ($event->getOrder()) {

                $order = $event->getOrder();

                if (!$order || !$order->getId()) {
                    return;
                }

                $this->logger->info(
                    'CheckoutFix:Checkout Event Triggered | Order #'
                    . $order->getIncrementId()
                );

                // Already customer order
                if (!$order->getCustomerIsGuest()) {

                    $this->logger->info(
                        'CheckoutFix: Already customer order'
                    );

                    return;
                }

                $email = $order->getCustomerEmail();

                if (!$email) {

                    $this->logger->info(
                        'CheckoutFix: Empty customer email'
                    );

                    return;
                }

                try {

                    $customer = $this->customerRepository->get($email);

                    $this->linkOrder($order, $customer);

                } catch (NoSuchEntityException $e) {

                    $this->logger->info(
                        'CheckoutFix: No customer found for email '
                        . $email
                    );
                }
            }

        } catch (\Exception $e) {

            $this->logger->critical(
                'CheckoutFix Error: '
                . $e->getMessage()
            );
        }
    }

    /**
     * Link order to customer
     *
     * @param \Magento\Sales\Model\Order $order
     * @param \Magento\Customer\Api\Data\CustomerInterface $customer
     * @return void
     */
    protected function linkOrder($order, $customer)
    {
        try {

            $this->logger->info(
                'CheckoutFix: Linking Order #'
                . $order->getIncrementId()
                . ' To Customer ID '
                . $customer->getId()
            );

            $order->setCustomerId($customer->getId());
            $order->setCustomerIsGuest(0);
            $order->setCustomerGroupId($customer->getGroupId());
            $order->setCustomerFirstname($customer->getFirstname());
            $order->setCustomerLastname($customer->getLastname());

            $this->orderRepository->save($order);

            $this->logger->info(
                'CheckoutFix: Order linked successfully'
            );

        } catch (\Exception $e) {

            $this->logger->critical(
                'CheckoutFix Link Error: '
                . $e->getMessage()
            );
        }
    }
}