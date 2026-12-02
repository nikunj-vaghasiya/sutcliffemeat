<?php

namespace Digital\Recipes\Model\Source;

use Magento\Framework\Data\OptionSourceInterface;


class Cookemuprecipesoptions implements OptionSourceInterface
{
   
  public function toOptionArray(){
    
         return [
            ['label' => __('-- Please Select --'), 'value' => ''],
            ['label' => __('Cookemup Camping Recipes'), 'value' => '1'],
        ];
    }
}