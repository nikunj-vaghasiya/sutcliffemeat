<?php
namespace Digital\DetrackConsignment\Logger;

use Monolog\Logger;
use Magento\Framework\Logger\Handler\Base;

class CompleteHandler extends Base
{
    protected $fileName = '/var/log/detrackOrderComplete.log';
    protected $loggerType = Logger::DEBUG;
}
