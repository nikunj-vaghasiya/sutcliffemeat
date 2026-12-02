<?php

namespace Digital\Shippingedit\Controller\Adminhtml\Order;

use Magento\Backend\App\Action;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Exception\InputException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Sales\Model\Order\Email\Sender\OrderCommentSender;
use Psr\Log\LoggerInterface;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\Translate\Inline\StateInterface;

/**
 * Class UpdateDescription
 */
class UpdateDescription extends \Magento\Backend\App\Action implements HttpPostActionInterface
{
    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * @var OrderRepositoryInterface
     */
    protected $orderRepository;
    
    protected $resultJsonFactory;

    /**
     * @var OrderCommentSender
     */
    protected $orderCommentSender;

    /**
     * @var TransportBuilder
     */
    protected $transportBuilder;

    /**
     * @var StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @var StateInterface
     */
    protected $inlineTranslation;

    /**
     * @param Action\Context $context
     * @param OrderRepositoryInterface $orderRepository
     * @param \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory
     * @param LoggerInterface $logger
     * @param OrderCommentSender $orderCommentSender
     * @param TransportBuilder $transportBuilder
     * @param StoreManagerInterface $storeManager
     * @param StateInterface $inlineTranslation
     */
    public function __construct(
        Action\Context $context,
        OrderRepositoryInterface $orderRepository,
        \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory,
        LoggerInterface $logger,
        OrderCommentSender $orderCommentSender,
        TransportBuilder $transportBuilder,
        StoreManagerInterface $storeManager,
        StateInterface $inlineTranslation
    ) {
        $this->orderRepository = $orderRepository;
        $this->logger = $logger;
        $this->resultJsonFactory = $resultJsonFactory;
        $this->orderCommentSender = $orderCommentSender;
        $this->transportBuilder = $transportBuilder;
        $this->storeManager = $storeManager;
        $this->inlineTranslation = $inlineTranslation;
        parent::__construct($context);
    }

    /**
     * {@inheritdoc}
     */
    protected function _isAllowed()
    {
        return true;
    }

    /**
     * Initialize order model instance
     *
     * @return \Magento\Sales\Api\Data\OrderInterface|false
     */
    protected function _initOrder()
    {
        $id = $this->getRequest()->getParam('order_id');
        try {
            $order = $this->orderRepository->get($id);
        } catch (NoSuchEntityException $e) {
            $this->messageManager->addErrorMessage(__('This order no longer exists.'));
            $this->_actionFlag->set('', self::FLAG_NO_DISPATCH, true);
            return false;
        } catch (InputException $e) {
            $this->messageManager->addErrorMessage(__('This order no longer exists.'));
            $this->_actionFlag->set('', self::FLAG_NO_DISPATCH, true);
            return false;
        }
        return $order;
    }

    /**
     * Edit shipping description
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        $order = $this->_initOrder();
        $redirectUrl = $this->getUrl('sales/order/index');
        if ($order) {
            try {
                $shipDescr = $this->getRequest()->getPost('shipping_description', '');
                $customComment = $this->getRequest()->getPost('custom_comment', '');
                $notifyCustomer = $this->getRequest()->getPost('notify_customer', false);

                if ($this->getRequest()->getParam('order_id', false)) {
                    $redirectUrl = $this->getUrl('sales/order/view', ['order_id' => $this->getRequest()->getParam('order_id')]);
                }

                if (!$shipDescr) {
                    throw new \Magento\Framework\Exception\LocalizedException(
                        __('The shipping description is missing. Please try again.')
                    );
                }

                $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/updtShipDescription.log');
                $logger = new \Zend_Log();
                $logger->addWriter($writer);

                $prevDescr = $order->getShippingDescription();
                $logger->info('=========');
                $logger->info('Order ID: ' . $order->getId() . ' - Increment ID: ' . $order->getIncrementId());
                $logger->info('Prev Description: ' . $prevDescr);
                $logger->info('New Description: ' . $shipDescr);
                if (!empty($customComment)) {
                    $logger->info('Comment: ' . $customComment);
                }
                $logger->info('=========');

                $order->setShippingDescription($shipDescr);
                $order->save();

                if (!empty($customComment)) {
                    $history = $order->addStatusHistoryComment($customComment, false);
                    $history->setIsCustomerNotified(false);
                    $history->save();
                }

                if ($notifyCustomer && !empty($customComment)) {
                    try {
                        // Send custom email about shipping description update
                        $this->inlineTranslation->suspend();

                        $store = $this->storeManager->getStore();

                        $transport = $this->transportBuilder
                            ->setTemplateIdentifier('digital_shippingedit_custom_shipping_description_update') // your custom template id from email_templates.xml
                            ->setTemplateOptions([
                                'area' => \Magento\Framework\App\Area::AREA_FRONTEND,
                                'store' => $store->getId(),
                            ])
                            ->setTemplateVars([
                                'order' => $order,
                                'shipping_description' => $shipDescr,
                                'custom_comment' => $customComment,
                                'customer_name' => $order->getCustomerName(),
                            ])
                            ->setFromByScope('sales') // sender identity from Store Email Addresses config
                            ->addTo($order->getCustomerEmail(), $order->getCustomerName())
                            ->getTransport();

                        $transport->sendMessage();

                        $this->inlineTranslation->resume();
                    } catch (\Exception $e) {
                        $this->messageManager->addErrorMessage(__('Unable to send email notification.'));
                        $this->logger->error($e->getMessage());
                    }
                }

                $this->messageManager->addSuccessMessage(__('Shipping description has been saved.'));
                $response = [
                    'success' => true,
                    'redirect' => $redirectUrl,
                ];
            } catch (\Magento\Framework\Exception\LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
                $response = ['error' => true, 'redirect' => $redirectUrl];
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('We cannot add order history.'));
                $response = ['error' => true, 'redirect' => $redirectUrl];
            }
        } else {
            $response = ['error' => true, 'redirect' => $redirectUrl];
        }

        if (is_array($response)) {
            $resultJson = $this->resultJsonFactory->create();
            $resultJson->setData($response);
            return $resultJson;
        }

        return $this->resultRedirectFactory->create()->setPath('sales/*/');
    }
}
