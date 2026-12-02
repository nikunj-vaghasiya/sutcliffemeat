<?php
namespace Digital\Faq\Controller\Adminhtml\Faq;

use Magento\Backend\App\Action;

abstract class Faq extends Action
{
    /**
     * Authorization level of a basic admin session
     *
     * @see _isAllowed()
     */
    /*@codingStandardsIgnoreStart*/
    const ADMIN_RESOURCE = 'Digital_Faq::Faq';
    /*@codingStandardsIgnoreEnd*/
}
