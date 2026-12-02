<?php

namespace Digital\DetrackConsignment\Cron;

use Magento\Sales\Model\ResourceModel\Order\CollectionFactory;
use Magento\Sales\Model\Order\Email\Sender\OrderSender;
use Magento\Sales\Api\OrderRepositoryInterface;
use Psr\Log\LoggerInterface;
use Magento\Framework\App\State;
use Magento\Framework\App\Area;



class OrderConfirmationEmail
{
    protected $orderCollectionFactory;
    protected $orderSender;
    protected $orderRepository;
    protected $logger;
    protected $state;

    public function __construct(
        CollectionFactory $CollectionFactory,
        OrderSender $OrderSender,
        OrderRepositoryInterface $OrderRepositoryInterface,
        LoggerInterface $logger,
        State $state
    ) {
        $this->orderCollectionFactory = $CollectionFactory;
        $this->orderSender = $OrderSender;
        $this->orderRepository = $OrderRepositoryInterface;
        $this->logger = $logger;
         $this->state = $state;
    }

    public function execute()
    {

        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/orderconfirmationemail.log');
        $logger = new \Zend_Log();
        $logger->addWriter($writer);

        $logger->info('=============================');
        
        $logger->info('OrderEmailSender Cron: Started');

        try {
           $this->state->setAreaCode(Area::AREA_FRONTEND);
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            // Area code already set, continue execution
        }

        try {
            $today = date('Y-m-d');

            $orderCollection = $this->orderCollectionFactory->create();

            $from = $today . ' 00:00:00';
            $to   = $today . ' 23:59:59';


            // echo $from;
            // echo "\n";
            // echo $to;
            // die;

            $orderCollection->addFieldToFilter('status', ['nin' => ['canceled','pending_payment','closed','complete']]);

            $orderCollection->addFieldToFilter('created_at', [
                'from' => $from,
                'to'   => $to
            ]);

            // $orderCollection->addFieldToFilter(
            //     ['email_sent', 'send_email'],
            //     [
            //         ['null' => true],
            //         ['null' => true],
            //     ]
            // );

            // $orderCollection->addFieldToFilter(
            //     'email_sent',
            //     ['null' => true]
            // );

            $orderCollection->addFieldToFilter('email_sent', ['neq' => 1]);
            $orderCollection->addFieldToFilter('send_email', 1);

            $sentCount = 0;
            $errorCount = 0;

            foreach ($orderCollection as $order) {

                try {
                    $order = $this->orderRepository->get($order->getId());

                    // Double check to avoid duplicates
                    if ($order->getEmailSent() == 1) {
                        continue;
                    }

                    $order->setEmailSent(0);
                    $this->orderRepository->save($order);

                    $result = $this->orderSender->send($order);

                    if ($result) {
                        $order->setEmailSent(1);
                        $this->orderRepository->save($order);

                        $logger->info(
                            'Email sent successfully for Order #' . $order->getIncrementId()
                        );

                        $sentCount++;
                    } else {
                        $logger->warning(
                            'Email sending returned false for Order #' . $order->getIncrementId()
                        );
                    }

                } catch (\Exception $e) {
                    $errorCount++;

                    $logger->error(
                        'Error sending email for Order #' . $order->getIncrementId() .
                        ' - ' . $e->getMessage()
                    );
                }
            }

            $logger->info(
                'OrderEmailSender Cron: Completed. Sent: ' . $sentCount . ', Errors: ' . $errorCount
            );

        } catch (\Exception $e) {
            $logger->info('OrderEmailSender Cron: ' . $e->getMessage());
        }
    }
}
