<?php

namespace Digital\Recipes\Model\Source;

use Magento\Framework\Data\OptionSourceInterface;


class Christmasrecipesoptions implements OptionSourceInterface
{
   
  public function toOptionArray(){
    
         return [
            ['label' => __('-- Please Select --'), 'value' => ''],
            ['label' => __('Christmas Recipes'), 'value' => '1'],
        ];
    }
}