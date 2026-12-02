<?php
namespace Digital\Popup\Controller\Adminhtml\Popup;

use Digital\Popup\Controller\Adminhtml\AbstractPopup;
use Digital\Popup\Model\ImageField;

class Edit extends AbstractPopup
{

    /**
     * Execute
     *
     * @return void
     */

    /* @codingStandardsIgnoreStart */
    public function execute()
    {
        /** @var \Digital\Popup\Model\Popup $model */
        $model = $this->popupFactory->create();
        $this->_coreRegistry->register('current_popup', $model);

        $id = $this->getRequest()->getParam('id');
        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This popup no longer exists.'));
                $this->_redirect('popup/popup/*');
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
            $id ? __('Edit Popup') : __('New Popup'),
            $id ? __('Edit Popup') : __('New Popup')
        );

        $this->_view->getPage()->getConfig()->getTitle()->prepend(
            $model->getId() ? $model->getName() : __('New Popup')
        );
        $this->_view->renderLayout();
    }
    /* @codingStandardsIgnoreEnd */
}
