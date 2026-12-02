<?php
namespace Digital\Faq\Block\Adminhtml\System\Config\Field;

use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;

class FaqBlockInfo extends Field
{
    /**
     * Template path
     *
     * @var string
     */
    protected $_template = 'Digital_Faq::system/config/Field/FaqBlockInfo.phtml';

    /**
     * Render fieldset html
     *
     * @param AbstractElement $element
     * @return string
     */
    public function render(AbstractElement $element)
    {
        return $this->_decorateRowHtml($element, "<td colspan='2'>" . $this->toHtml() . '</td>');
    }
}
