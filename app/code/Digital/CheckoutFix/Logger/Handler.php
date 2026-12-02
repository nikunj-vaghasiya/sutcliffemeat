<?php
namespace Digital\CheckoutFix\Logger;

use Magento\Framework\Logger\Handler\Base;
use Monolog\Logger;

class Handler extends Base
{
    /**
     * @var string
     */
    protected $fileName = '/var/log/checkoutfix.log';

    /**
     * @var int
     */
    protected $loggerType = Logger::INFO;
}