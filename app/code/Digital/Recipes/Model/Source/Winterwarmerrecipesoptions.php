<?php

namespace Digital\Recipes\Model\Source;

use Magento\Framework\Data\OptionSourceInterface;


class Winterwarmerrecipesoptions implements OptionSourceInterface
{
   
  public function toOptionArray(){
    
         return [
            ['label' => __('-- Please Select --'), 'value' => ''],
            ['label' => __('Winter Warmer Recipes'), 'value' => '1'],
        ];
    }
}