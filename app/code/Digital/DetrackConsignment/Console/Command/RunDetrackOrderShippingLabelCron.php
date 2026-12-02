<?php
namespace Digital\DetrackConsignment\Console\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Digital\DetrackConsignment\Cron\DetrackOrderShippinglabel;

class RunDetrackOrderShippingLabelCron extends Command
{
    protected $detrackOrderShippinglabel;

    public function __construct(DetrackOrderShippinglabel $detrackOrderShippinglabel)
    {
        $this->detrackOrderShippinglabel = $detrackOrderShippinglabel;
        parent::__construct();
    }

    protected function configure()
    {
        $this->setName('custom:detrack-order-shipping-label')
             ->setDescription('Detrack Order shipping label generate');
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $this->detrackOrderShippinglabel->execute();
        $output->writeln('<info>detrack-order-label-generate-successfully.</info>');
        return Command::SUCCESS;
    }
}
