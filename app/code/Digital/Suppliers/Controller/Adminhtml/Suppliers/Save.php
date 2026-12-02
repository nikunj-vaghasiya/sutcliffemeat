<?php
namespace Digital\Suppliers\Controller\Adminhtml\Suppliers;

use Digital\Suppliers\Controller\Adminhtml\AbstractSuppliers;
use Magento\Framework\Exception\LocalizedException;

class Save extends AbstractSuppliers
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
            /** @var \Digital\Suppliers\Model\Suppliers $model */
            $model = $this->suppliersFactory->create();
            if (!empty($data['suppliers_id'])) {
                $model->load($data['suppliers_id']);
                if (!$model->getId()) {
                    throw new LocalizedException(__('Wrong Suppliers Id: %1.', $data['suppliers_id']));
                }
            }
            $model->addData($data);
            $this->_objectManager->get(\Magento\Backend\Model\Session::class)->setPageData($model->getData());
            try {
                $this->_eventManager->dispatch(
                    'controller_action_digital_suppliers_save_entity_before',
                    ['controller' => $this, 'suppliers' => $model]
                );
                $model->save();
                $this->messageManager->addSuccessMessage(__('The Suppliers has been saved.'));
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
