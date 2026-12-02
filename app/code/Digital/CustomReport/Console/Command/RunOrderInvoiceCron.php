<?php
namespace Digital\CustomReport\Console\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Digital\CustomReport\Cron\GenerateInvoices;

class RunOrderInvoiceCron extends Command
{
    protected $generateInvoices;

    public function __construct(GenerateInvoices $generateInvoices)
    {
        $this->generateInvoices = $generateInvoices;
        parent::__construct();
    }

    protected function configure()
    {
        $this->setName('custom:generate-order-invoice')
             ->setDescription('Generate and send daily order invoice PDF');
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $this->generateInvoices->execute();
        $output->writeln('<info>Daily order invoice generated successfully.</info>');
        return Command::SUCCESS;
    }
}
