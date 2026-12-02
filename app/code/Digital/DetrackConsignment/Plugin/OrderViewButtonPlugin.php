<?php
namespace Digital\DetrackConsignment\Plugin;

use Magento\Sales\Block\Adminhtml\Order\View as OrderView;
use Magento\Framework\App\ResourceConnection;

class OrderViewButtonPlugin
{
    protected $resource;

    public function __construct(ResourceConnection $resource)
    {
        $this->resource = $resource;
    }

    public function beforeSetLayout(OrderView $subject)
    {
        $order = $subject->getOrder();
        $orderIncrementId = $order->getIncrementId(); // e.g. "000021969"

        $deliveryZone = $order->getDeliveryZone();

        if (
            $deliveryZone === 'Southern Highlands and Shoalhaven' ||
            $deliveryZone === 'ACT Regional' ||
            $deliveryZone === 'ACT'
        ) {
            return;
        }

        $connection = $this->resource->getConnection();
        $tableName = $this->resource->getTableName('integration_order');

        $select = $connection->select()
            ->from($tableName, ['order_id'])
            ->where('order_id = ?', $orderIncrementId)
            ->limit(1);

        $result = $connection->fetchOne($select);

        // Only show the button if order_id is NOT in the integration_order table
        if (!$result && $order->getShippingAddress()) {
            $url = $subject->getUrl('detrackconsignment/order/createconsignment', ['order_id' => $order->getId()]);

            $subject->addButton(
                'detrack_custom_button',
                [
                    'label' => __('Create Detrack Consignment'),
                    'onclick' => "setLocation('{$url}')",
                    'class' => 'detrackconsignment'
                ]
            );
        }
    }
}