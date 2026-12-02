<?php
namespace Digital\Faq\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class PageType implements OptionSourceInterface
{
    /*@codingStandardsIgnoreStart*/
    const SCROLL = 'scroll';
    const AJAX = 'ajax';
    /*@codingStandardsIgnoreEnd*/

    /**
     * Get page type
     *
     * @return array
     */
    public function toOptionArray()
    {
        return [
            ['value' => self::SCROLL, 'label' => 'Scroll'],
            ['value' => self::AJAX, 'label' => 'Ajax'],
        ];
    }
}
