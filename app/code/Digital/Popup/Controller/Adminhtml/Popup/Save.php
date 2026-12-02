<?php
namespace Digital\Popup\Controller\Adminhtml\Popup;

use Digital\Popup\Controller\Adminhtml\AbstractPopup;
use Magento\Framework\Exception\LocalizedException;

class Save extends AbstractPopup
{
    /**
     * Execute
     *
     * @return $this|\Magento\Framework\App\ResponseInterface|\Magento\Framework\Controller\ResultInterface
     * @throws LocalizedException
     */
    public function execute()
    {
        $data = $this->getRequest()->getPostValue();

        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        if ($data) {
            /** @var \Digital\Popup\Model\Popup $model */
            $model = $this->popupFactory->create();
            if (!empty($data['popup_id'])) {
                $model->load($data['popup_id']);
                if (!$model->getId()) {
                    throw new LocalizedException(__('Wrong Popup Id: %1.', $data['popup_id']));
                }
            }
            $model->addData($data);
            $this->_objectManager->get(\Magento\Backend\Model\Session::class)->setPageData($model->getData());
            try {
                $this->_eventManager->dispatch(
                    'controller_action_digital_popup_save_entity_before',
                    ['controller' => $this, 'popup' => $model]
                );
                $model->save();
                $this->messageManager->addSuccessMessage(__('The Popup has been saved.'));
                $this->_objectManager->get(\Magento\Backend\Model\Session::class)->setPageData(false);
                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath('*/*/edit', ['id' => $model->getId(), '_current' => true]);
                }

                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__($e->getMessage()));
                $this->_objectManager->get(\Psr\Log\LoggerInterface::class)->critical($e->getMessage());
                return $resultRedirect->setPath('*/*/edit', ['id' => $this->getRequest()->getParam('id')]);
            }
        }
        return $resultRedirect->setPath('*/*/');
    }
}
