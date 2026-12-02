<?php
namespace Digital\Competition\Controller\Adminhtml\Competition;

use Digital\Competition\Controller\Adminhtml\AbstractCompetition;
use Digital\Competition\Model\ImageField;

class Edit extends AbstractCompetition
{

    /**
     * Execute
     *
     * @return void
     */

    /* @codingStandardsIgnoreStart */
    public function execute()
    {
        /** @var \Digital\Competition\Model\Competition $model */
        $model = $this->competitionFactory->create();
        $this->_coreRegistry->register('current_competition', $model);

        $id = $this->getRequest()->getParam('id');
        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This competition no longer exists.'));
                $this->_redirect('competition/competition/*');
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
            $id ? __('Edit Competition') : __('New Competition'),
            $id ? __('Edit Competition') : __('New Competition')
        );

        $this->_view->getPage()->getConfig()->getTitle()->prepend(
            $model->getId() ? $model->getTitle() : __('New Competition')
        );
        $this->_view->renderLayout();
    }
    /* @codingStandardsIgnoreEnd */
}
