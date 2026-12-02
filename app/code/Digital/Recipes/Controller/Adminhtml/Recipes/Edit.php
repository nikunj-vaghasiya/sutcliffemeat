<?php
namespace Digital\Recipes\Controller\Adminhtml\Recipes;

use Digital\Recipes\Controller\Adminhtml\AbstractRecipes;
use Digital\Recipes\Model\ImageField;

class Edit extends AbstractRecipes
{

    /**
     * Execute
     *
     * @return void
     */

    /* @codingStandardsIgnoreStart */
    public function execute()
    {
        /** @var \Digital\Recipes\Model\Recipes $model */
        $model = $this->recipesFactory->create();
        $this->_coreRegistry->register('current_recipes', $model);

        $id = $this->getRequest()->getParam('id');
        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This recipes no longer exists.'));
                $this->_redirect('recipes/recipes/*');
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
            $id ? __('Edit Recipes') : __('New Recipes'),
            $id ? __('Edit Recipes') : __('New Recipes')
        );

        $this->_view->getPage()->getConfig()->getTitle()->prepend(
            $model->getId() ? $model->getTitle() : __('New Recipes')
        );
        $this->_view->renderLayout();
    }
    /* @codingStandardsIgnoreEnd */
}
