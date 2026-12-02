<?php
namespace Digital\CustomReport\Block\Adminhtml\Filter\Form;

class Fieldsets extends \Digital\CustomReport\Block\Adminhtml\Filter\Form
{
    protected function _prepareForm()
    {
        $actionUrl = $this->getUrl($this->getFormActionUrl());

         /** @var \Magento\Framework\Data\Form $form */

        $form = $this->_formFactory->create(
            [
                'data' => [
                    'id' => 'filter_form',
                    'name' => 'filter_form',
                    'action' => $actionUrl,
                    'method' => 'post'
                ]
            ]
        );

        $htmlIdPrefix = 'sales_report_';

        $form->setHtmlIdPrefix($htmlIdPrefix);

        $fieldset = $form->addFieldset('base_fieldset', ['legend' => __('Filter')]);
             
        $fieldset->addField(
            'date_from',
            'date',
            [
                'name' => 'date_from',
                'label' => __('Date From'),
                'id' => 'start_date',
                'title' => __('Date From'),
                'date_format' => 'dd/MM/yyyy',
                'show_time' => false,
                'readonly' => true,
                'required' => true
            ]
        );
        
        $fieldset->addField(
            'date_to',
            'date',
            [
                'name' => 'date_to',
                'label' => __('Date To'),
                'id' => 'start_date',
                'title' => __('Date To'),
                'date_format' => 'dd/MM/yyyy',
                'show_time' => false,
                'readonly' => true,
                'required' => true
            ]
        );

        // $fieldset->addField(
        //     'shipping_description_date',
        //     'date',
        //     [
        //         'name' => 'shipping_description_date',
        //         'label' => __('Delivery Date'),
        //         'id' => 'shipping_description_date',
        //         'title' => __('Delivery Date'),
        //         'date_format' => 'dd/MM/yyyy', // or your preferred format
        //         'required' => true
        //     ]
        // );

        $fieldset->addField(
            'postcode',
            'text',
            [
                'name' => 'postcode',
                'label' => __('Postcode'),
                'id' => 'postcode',
                'title' => __('Postcode'),
                'required' => false,
                'style' => 'width:18%;'
            ]
        );

            // define field dependencies
        $form->setUseContainer(true);
        $this->setForm($form);
        return parent::_prepareForm();
    }
}