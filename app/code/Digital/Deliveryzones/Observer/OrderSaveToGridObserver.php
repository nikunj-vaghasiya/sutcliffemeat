<?php
namespace Digital\Deliveryzones\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;

class OrderSaveToGridObserver implements ObserverInterface
{
    protected $resourceConnection;

    public function __construct(
        \Magento\Framework\App\ResourceConnection $resourceConnection
    ) {
        $this->resourceConnection = $resourceConnection;
    }

    public function execute(Observer $observer)
    {
        $order = $observer->getEvent()->getOrder();

        $connection = $this->resourceConnection->getConnection();
        $gridTable = $this->resourceConnection->getTableName('sales_order_grid');

        $connection->update(
            $gridTable,
            ['delivery_zone' => $order->getData('delivery_zone')],
            ['entity_id = ?' => $order->getId()]
        );
    }
}
