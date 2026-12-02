<?php
namespace Digital\DetrackConsignment\Logger;

use Monolog\Logger;
use Magento\Framework\Logger\Handler\Base;

class ShippinglabelHandler extends Base
{
    protected $fileName = '/var/log/detrackOrderShippingLabel.log';
    protected $loggerType = Logger::DEBUG;
}
