<?php

namespace Digital\Shippingedit\Block\Adminhtml\Order\Shipping;

use Magento\Sales\Model\Order;

class Info extends \Magento\Sales\Block\Adminhtml\Order\AbstractOrder
{
    /**
     * Core registry
     *
     * @var \Magento\Framework\Registry
     */
    protected $_coreRegistry = null;

    /**
     * Admin helper
     *
     * @var \Magento\Sales\Helper\Admin
     */
    protected $_adminHelper;

    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Framework\Registry $registry
     * @param \Magento\Sales\Helper\Admin $adminHelper
     * @param array $data
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Framework\Registry $registry,
        \Magento\Sales\Helper\Admin $adminHelper,
        array $data = []
    ) {
        $this->_adminHelper = $adminHelper;
        $this->_coreRegistry = $registry;
        parent::__construct($context, $registry, $adminHelper, $data);
    }

    /**
     * Get order back/cancel action URL.
     *
     * @param int $orderId
     * @return string
     */
    public function getBackUrl()
    {
        $order = $this->getOrder();

        return $this->getUrl('sales/order/view', ['order_id' => $order->getId()]);
    }

    /**
     * Get order edit action URL.
     *
     * @param int $orderId
     * @return string
     */
    public function getShippingEditUrl()
    {
        $order = $this->getOrder();

        return $this->getUrl('sales/order/view', ['order_id' => $order->getId(), 'edit_section' => 'shipdescription']);
    }

    /**
     * Get order update action URL.
     *
     * @param int $orderId
     * @return string
     */
    public function getShippingPostUrl()
    {
        $order = $this->getOrder();

        return $this->getUrl('shippingedit/order/updateDescription', ['order_id' => $order->getId()]);
    }

    /**
     * Is shipment section editable
     *
     * @return bool
     */
    public function isEditShipment()
    {
        return ($this->getRequest()->getParam('edit_section', '') === 'shipdescription') ? true : false;
    }
}
