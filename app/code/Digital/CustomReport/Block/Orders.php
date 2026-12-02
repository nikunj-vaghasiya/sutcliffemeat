<?php
namespace Digital\CustomReport\Block;

class Orders extends \Magento\Framework\View\Element\Template
{

    protected $_orderCollectionFactory;
    protected $orderRepository;
    protected $_dataHelper;
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Sales\Model\ResourceModel\Order\CollectionFactory $orderCollectionFactory,
        \Digital\CustomReport\Helper\Data $dataHelper,
        \Magento\Sales\Api\OrderRepositoryInterface $orderRepository
    ) {
        $this->_orderCollectionFactory = $orderCollectionFactory;
        $this->orderRepository = $orderRepository;
        $this->_dataHelper = $dataHelper;
        parent::__construct($context);
    }

    public function isEnabledModule()
    {
        return $this->_dataHelper->isEnabled();
    }

    public function getOrderCollection()
    {
        $collection = $this->_orderCollectionFactory->create()
         ->addAttributeToSelect('*');
      
        return $collection;
    }

    public function getOrderCollectionByCustomerId($customerId)
    {
        $collection = $this->_orderCollectionFactory()->create($customerId)
         ->addFieldToSelect('*')
         ->addFieldToFilter(
             'status',
             ['in' => $this->_orderConfig->getVisibleOnFrontStatuses()]
         )
         ->setOrder(
             'created_at',
             'desc'
         );
 
        return $collection;
    }

    /* Load Order data by order_id */
    public function getOrderData($order_id)
    {
        try {
            $order = $this->orderRepository->get($order_id);
        } catch (\Magento\Framework\Exception\NoSuchEntityException $e) {
            throw new \Magento\Framework\Exception\LocalizedException(__('This order no longer exists.'));
        }
        return $order;
    }
}
