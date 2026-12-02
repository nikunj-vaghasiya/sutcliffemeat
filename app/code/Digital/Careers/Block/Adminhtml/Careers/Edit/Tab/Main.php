<?php
namespace Digital\Careers\Block\Adminhtml\Careers\Edit\Tab;

/**
 * Contact page edit form main tab
 */

class Main extends \Magento\Backend\Block\Widget\Form\Generic implements \Magento\Backend\Block\Widget\Tab\TabInterface
{
    /**
     * @var \Magento\Store\Model\System\Store
     */

    protected $_systemStore;

    /**
     * @param \Magento\Backend\Block\Template\Context   $context
     * @param \Magento\Framework\Registry               $registry
     * @param \Magento\Framework\Data\FormFactory       $formFactory
     * @param \Magento\Store\Model\System\Store         $systemStore
     * @param array                                     $data
     */

    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Framework\Registry $registry,
        \Magento\Framework\Data\FormFactory $formFactory,
        \Magento\Store\Model\System\Store $systemStore,
        array $data = []
    ) {
        $this->_systemStore = $systemStore;
        parent::__construct($context, $registry, $formFactory, $data);
    }

    /**
     * Prepare form
     *
     * @return $this
     */

    protected function _prepareForm()
    {
        /* @var $model \Magento\Cms\Model\Page */
        $model = $this->_coreRegistry->registry('careers');
        /*
         * Checking if user have permissions to save information
         */
        if ($this->_isAllowedAction('Digital_Careers::save')) {
            $isElementDisabled = false;
            $isDisabled = false;
        } else {
            $isElementDisabled = true;
            $isDisabled = false;
        }

        /** @var \Magento\Framework\Data\Form $form */

        $form = $this->_formFactory->create();
        $form->setHtmlIdPrefix('careers_main_');
        $fieldset = $form->addFieldset('base_fieldset', ['legend' => __('Careers Information')]);
        if ($model->getId()) {
            $fieldset->addField('careers_id', 'hidden', ['name' => 'careers_id']);
        }

        if ($model->getFirstname()) {
            $fieldset->addField(
                'firstname',
                'label',
                [
                    'name' => 'firstname',
                    'label' => __('First Name:'),
                    'title' => __('First Name'),
                    'disabled' => $isElementDisabled,
                ]
            );
        }

        if ($model->getLastname()) {
            $fieldset->addField(
                'lastname',
                'label',
                [
                    'name' => 'lastname',
                    'label' => __('Last Name:'),
                    'title' => __('Last Name'),
                    'disabled' => $isElementDisabled,
                ]
            );
        }

        if ($model->getPosition()) {
            $fieldset->addField(
                'position',
                'label',
                [
                    'name' => 'position',
                    'label' => __('Position:'),
                    'title' => __('position'),
                    'disabled' => $isElementDisabled,
                ]
            );
        }

        if ($model->getEmail()) {
            $fieldset->addField(
                'email',
                'label',
                [
                    'name' => 'email',
                    'label' => __('Email:'),
                    'title' => __('Email'),
                    'disabled' => $isElementDisabled,
                ]
            );
        }

        if ($model->getPhone()) {
            $fieldset->addField(
                'phone',
                'label',
                [
                    'name' => 'phone',
                    'label' => __('Phone:'),
                    'title' => __('Phone'),
                    'disabled' => $isElementDisabled,
                ]
            );
        }

        if ($model->getStore()) {
            $fieldset->addField(
                'store',
                'label',
                [
                    'name' => 'store',
                    'label' => __('Store:'),
                    'title' => __('Store'),
                    'disabled' => $isElementDisabled,
                ]
            );
        }

        if ($model->getAddress()) {
            $fieldset->addField(
                'address',
                'label',
                [
                    'name' => 'address',
                    'label' => __('Address:'),
                    'title' => __('Address'),
                    'disabled' => $isElementDisabled,
                ]
            );
        }

        if ($model->getMessage()) {
            $fieldset->addField(
                'message',
                'label',
                [
                    'name' => 'message',
                    'label' => __('Message:'),
                    'title' => __('Message'),
                    'disabled' => $isElementDisabled,
                ]
            );
        }

         $fieldset->addType('custom_image',\Digital\Careers\Block\Adminhtml\Careers\Renderer\CustomImage::class);
        if ($model->getResume()) {

            $fieldset->addField('resume','custom_image',

                [

                    'name' => 'resume',

                    'label' => __('Resume:'),

                    'title' => __('Resume'),                

                    'disabled' => $isElementDisabled

                ]

            );

        }
$fieldset->addType('custom_image',\Digital\Careers\Block\Adminhtml\Careers\Renderer\CustomImage::class);
        if ($model->getCoverletter()) {

            $fieldset->addField('coverletter','custom_image',

                [

                    'name' => 'cover_letter',

                    'label' => __('Cover Letter:'),

                    'title' => __('Cover Letter'),                

                    'disabled' => $isElementDisabled

                ]

            );

        }



        /*if (!$this->_storeManager->isSingleStoreMode()) {
            $field = $fieldset->addField(
                'stores',
                'multiselect',
                [
                    'name' => 'stores[]',
                    'label' => __('Store View'),
                    'title' => __('Store View'),
                    'required' => false,
                    'values' => $this->_systemStore->getStoreValuesForForm(false, true),
                    'disabled' => $isElementDisabled,
                ]
            );
            $renderer = $this->getLayout()->createBlock(
                \Magento\Backend\Block\Store\Switcher\Form\Renderer\Fieldset\Element::class
            );
            $field->setRenderer($renderer);
        } else {
            $fieldset->addField(
                'stores',
                'hidden',
                ['name' => 'stores[]', 'value' => $this->_storeManager->getStore(true)->getId()]
            );
            $model->setStores($this->_storeManager->getStore(true)->getId());
        } */


        if ($model->getCreatedAt()) {
            $fieldset->addField(
                'created_at',
                'label',
                [
                    'name' => 'created_at',
                    'label' => __('Created At:'),
                    'title' => __('Created At'),
                    'disabled' => $isElementDisabled,
                ]
            );
        }

        $this->_eventManager->dispatch('adminhtml_careers_edit_tab_main_prepare_form', ['form' => $form]);
        $form->setValues($model->getData());
        $this->setForm($form);
        return parent::_prepareForm();
    }

    /**
     * Prepare label for tab
     *
     * @return string
     */

    public function getTabLabel()
    {
        return __('Careers Information');
    }

    /**
     * Prepare title for tab
     *
     * @return string
     */

    public function getTabTitle()
    {
        return __('Careers Information');
    }

    /**
     * @inheritdoc
     */

    public function canShowTab()
    {
        return true;
    }

    /**
     * @inheritdoc
     */

    public function isHidden()
    {
        return false;
    }

    /**
     * Check permission for passed action
     *
     * @param string $resourceId
     * @return bool
     */

    protected function _isAllowedAction($resourceId)
    {
        return $this->_authorization->isAllowed($resourceId);
    }
}
