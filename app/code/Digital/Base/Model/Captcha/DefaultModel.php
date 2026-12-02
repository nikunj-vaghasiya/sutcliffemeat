<?php

namespace Digital\Base\Model\Captcha;

class DefaultModel extends \Magento\Captcha\Model\DefaultModel
{
    public function __construct(
    \Magento\Framework\Session\SessionManagerInterface $session,
    \Magento\Captcha\Helper\Data $captchaData,
    \Magento\Captcha\Model\ResourceModel\LogFactory $resLogFactory,
    $formId
    )
    {
        parent::__construct($session,$captchaData,$resLogFactory,$formId);

        $this->setDotNoiseLevel(10);
        $this->setLineNoiseLevel(0);
    }
}
