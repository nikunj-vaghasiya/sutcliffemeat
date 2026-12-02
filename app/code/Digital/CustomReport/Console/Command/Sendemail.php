<?php
namespace Digital\CustomReport\Console\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Digital\CustomReport\Cron\EmailGeneratedFiles;

class Sendemail extends Command
{
    protected $emailGeneratedFiles;

    public function __construct(EmailGeneratedFiles $emailGeneratedFiles)
    {
        $this->emailGeneratedFiles = $emailGeneratedFiles;
        parent::__construct();
    }

    protected function configure()
    {
        $this->setName('custom:send-generated-file-email')
             ->setDescription('Generate and send email');
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $this->emailGeneratedFiles->execute();
        $output->writeln('<info>send email successfully.</info>');
        return Command::SUCCESS;
    }
}
