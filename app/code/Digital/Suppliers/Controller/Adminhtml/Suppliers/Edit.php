<?php
namespace Digital\Suppliers\Controller\Adminhtml\Suppliers;

use Digital\Suppliers\Controller\Adminhtml\AbstractSuppliers;
use Digital\Suppliers\Model\ImageField;

class Edit extends AbstractSuppliers
{

    /**
     * Execute
     *
     * @return void
     */

    /* @codingStandardsIgnoreStart */
    public function execute()
    {
        /** @var \Digital\Suppliers\Model\Suppliers $model */
        $model = $this->suppliersFactory->create();
        $this->_coreRegistry->register('current_suppliers', $model);

        $id = $this->getRequest()->getParam('id');
        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This suppliers no longer exists.'));
                $this->_redirect('suppliers/suppliers/*');
                return;
            }
        }
        $data = $this->_objectManager->get('Magento\Backend\Model\Session')->getPageData(true);
        if (!empty($data)) {
            foreach (ImageField::getField() as $field) {
                unset($data[$field]);
            }
            $model->addData($data);
        }

        $this->_initAction();
        $this->_addBreadcrumb(
            $id ? __('Edit Suppliers') : __('New Suppliers'),
            $id ? __('Edit Suppliers') : __('New Suppliers')
        );

        $this->_view->getPage()->getConfig()->getTitle()->prepend(
            $model->getId() ? $model->getTitle() : __('New Suppliers')
        );
        $this->_view->renderLayout();
    }
    /* @codingStandardsIgnoreEnd */
}
