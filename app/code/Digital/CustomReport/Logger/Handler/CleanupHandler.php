<?php
namespace Digital\CustomReport\Logger\Handler;

use Monolog\Logger;
use Magento\Framework\Logger\Handler\Base;

class CleanupHandler extends Base
{
    protected $fileName = '/var/log/generated_files_cleanup.log';
    protected $loggerType = Logger::INFO;
}
