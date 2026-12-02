<?php
namespace Digital\CustomReport\Plugin\Sales\Block\Adminhtml\Order;

class ViewPlugin extends \Magento\Sales\Block\Adminhtml\Order\View
{
    protected function _construct()
    {
        parent::_construct();

        // echo 123;die;

        $order = $this->getOrder();
        if (!$order) {
            return;
        }

        if ($order->getIsVirtual()) {
            return;
        }

        $this->addButton(
            'print_product_labels',
            [
                'label' => __('Print Product Labels'),
                'class' => 'print',
                'onclick' => "setLocation('".$this->getUrl('digitalcustomreport/order/printLabel', ['order_id' => $order->getId()])."')"
            ],
            75
        );
    }
}
