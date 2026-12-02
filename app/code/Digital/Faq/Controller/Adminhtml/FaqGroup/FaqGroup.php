<?php
namespace Digital\Faq\Controller\Adminhtml\FaqGroup;

use Magento\Backend\App\Action;

abstract class FaqGroup extends Action
{
    /**
     * Authorization level of a basic admin session
     *
     * @see _isAllowed()
     */
    /*@codingStandardsIgnoreStart*/
    const ADMIN_RESOURCE = 'Digital_Faq::FaqGroup';
    /*@codingStandardsIgnoreEnd*/
}
