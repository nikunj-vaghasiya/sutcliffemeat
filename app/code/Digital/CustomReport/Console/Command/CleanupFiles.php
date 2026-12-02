<?php
namespace Digital\CustomReport\Console\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Digital\CustomReport\Cron\CleanupCustomFiles;

class CleanupFiles extends Command
{
    protected $cleanupCustomFiles;

    public function __construct(CleanupCustomFiles $cleanupCustomFiles)
    {
        $this->cleanupCustomFiles = $cleanupCustomFiles;
        parent::__construct();
    }

    protected function configure()
    {
        $this->setName('custom:cleanupFiles')
             ->setDescription('All custom files removed');
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $this->cleanupCustomFiles->execute();
        $output->writeln('<info>All custom files removed.</info>');
        return Command::SUCCESS;
    }
}
