<?php
namespace Digital\DetrackConsignment\Logger;

use Monolog\Logger;
use Magento\Framework\Logger\Handler\Base;

class Handler extends Base
{
    protected $fileName = '/var/log/detrackConsignment.log';
    protected $loggerType = Logger::DEBUG;
}
