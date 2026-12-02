<?php

namespace Digital\Dynamicsuburb\Plugin;

class LayoutProcessor
{
    public function afterProcess(
        \Magento\Checkout\Block\Checkout\LayoutProcessor $subject,
        $result
    ) {
        $result['components']['checkout']['children']['steps']['children']['shipping-step']['children']['shippingAddress']['children']['shipping-address-fieldset']['children']['city'] = $this->getConfig();

        return $result;
    }

    private function getConfig()
    {
        $field = [
          'component' => 'Magento_Ui/js/form/element/select',
          'config' => [
              'customScope' => 'shippingAddress',
              'template' => 'ui/form/field',
              'elementTmpl' => 'ui/form/element/select',
          ],
          'dataScope' => 'shippingAddress.city',
          'label' => 'Suburb',
          'provider' => 'checkoutProvider',
          'visible' => true,
          'validation' => [],
          'sortOrder' => 85,
          'id' => 'city',
          'options' => [
              [
                  'value' => '',
                  'label' => 'Please select suburb',
              ]
          ]
        ];
        return $field;
    }    
}
