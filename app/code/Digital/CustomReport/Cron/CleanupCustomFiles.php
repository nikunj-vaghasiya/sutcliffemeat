<?php
namespace Digital\CustomReport\Cron;

use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Filesystem\Io\File;
use Digital\CustomReport\Logger\CleanupLogger;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;


class CleanupCustomFiles
{
    protected $logger;
    protected $fileIo;
    protected $varPath;
    protected $scopeConfig;

    public function __construct(
        CleanupLogger $logger,
        File $fileIo,
        DirectoryList $directoryList,
        ScopeConfigInterface $scopeConfig
    ) {
        $this->logger = $logger;
        $this->fileIo = $fileIo;
        $this->varPath = $directoryList->getPath(DirectoryList::VAR_DIR);
        $this->scopeConfig = $scopeConfig;
    }

    public function execute()
    {
        $this->logger->info('CleanupGeneratedFiles cron started.');

        $custom_downloadable_report_days = (int)$this->scopeConfig->getValue(
            'digitalcustomreport/cleanup/custom_downloadable_report_days',
            ScopeInterface::SCOPE_STORE
            ) ?: 15;

        $detrack_labels_days = (int)$this->scopeConfig->getValue(
                'digitalcustomreport/cleanup/detrack_labels_days',
                ScopeInterface::SCOPE_STORE
            ) ?: 15;

        $reports_days = (int)$this->scopeConfig->getValue(
                'digitalcustomreport/cleanup/reports_days',
                ScopeInterface::SCOPE_STORE
            ) ?: 15;

        try {
            $folders = [
                'custom_downloadable_report' => $custom_downloadable_report_days,   
                'detrack_labels'             => $detrack_labels_days,  
                'reports'                    => $reports_days,  
            ];

            foreach ($folders as $folder => $days) {
                $folderPath = $this->varPath . DIRECTORY_SEPARATOR . $folder;
                $this->logger->info("Checking folder: $folderPath");

                if (!is_dir($folderPath)) {
                    continue;
                }

                $this->cleanupFolder($folderPath, $days);
            }

            $this->logger->info('CleanupGeneratedFiles cron finished successfully.');
        } catch (\Exception $e) {
            $this->logger->error('Error in CleanupGeneratedFiles: ' . $e->getMessage());
        }
    }

    private function cleanupFolder($path, $days)
    {
        $now = time();
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($iterator as $fileInfo) {
            $filePath = $fileInfo->getPathname();
            $ageInDays = ($now - $fileInfo->getMTime()) / 86400;

            if ($fileInfo->isFile() && $ageInDays > $days) {
                if ($this->fileIo->fileExists($filePath)) {
                    $this->fileIo->rm($filePath);
                    $this->logger->info("Deleted file: $filePath");
                }
            }

            if ($fileInfo->isDir()) {
                // delete if empty, regardless of mtime
                $filesInside = glob($filePath . '/*');
                if (empty($filesInside)) {
                    $this->fileIo->rmdir($filePath);
                    $this->logger->info("Deleted empty folder: $filePath");
                }
            }
        }
    }
}
