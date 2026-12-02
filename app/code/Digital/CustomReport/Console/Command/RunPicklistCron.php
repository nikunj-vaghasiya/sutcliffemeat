<?php
namespace Digital\CustomReport\Console\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Digital\CustomReport\Cron\GeneratePicklistReport;

class RunPicklistCron extends Command
{
    protected $generatePicklistReport;

    public function __construct(GeneratePicklistReport $generatePicklistReport)
    {
        $this->generatePicklistReport = $generatePicklistReport;
        parent::__construct();
    }

    protected function configure()
    {
        $this->setName('custom:generate-picklist-report')
             ->setDescription('Generate and send daily picklist report PDF');
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $this->generatePicklistReport->execute();
        $output->writeln('<info>Daily picklist report generated successfully.</info>');
        return Command::SUCCESS;
    }
}
