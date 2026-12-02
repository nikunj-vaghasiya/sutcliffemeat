<?php
namespace Digital\CustomReport\Block\Adminhtml\Filter\Form;

class Fieldsetscust extends \Digital\CustomReport\Block\Adminhtml\Filter\Form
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
                'required' => true
            ]
        );

            // define field dependencies

       /* if ($this->getFieldVisibility('sales_rep_id') && $this->getFieldVisibility('day_statuses')) {

            $this->setChild('form_after', 
            $this->getLayout()->createBlock('Magento\Backend\Block\Widget\Form\Element\Dependence')
                    ->addFieldMap("{$htmlIdPrefix}sales_rep_id", 'sales_rep_id')
                    ->addFieldMap("{$htmlIdPrefix}day_statuses", 'day_statuses')
                    ->addFieldMap("{$htmlIdPrefix}show_delivery_provider", 'show_delivery_provider')
                    ->addFieldMap("{$htmlIdPrefix}delivery_provider", 'delivery_provider')
                    ->addFieldDependence('day_statuses', 'sales_rep_id', '1')
                    ->addFieldDependence('delivery_provider', 'show_delivery_provider', '1')
            );

        } */

        $form->setUseContainer(true);
        $this->setForm($form);
        return parent::_prepareForm();
    }
}
