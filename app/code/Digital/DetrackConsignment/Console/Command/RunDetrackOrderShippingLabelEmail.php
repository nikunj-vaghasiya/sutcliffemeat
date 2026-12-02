<?php
namespace Digital\DetrackConsignment\Console\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Digital\DetrackConsignment\Cron\EmailDetrackLabels;

class RunDetrackOrderShippingLabelEmail extends Command
{
    protected $emailDetrackLabels;

    public function __construct(EmailDetrackLabels $emailDetrackLabels)
    {
        $this->emailDetrackLabels = $emailDetrackLabels;
        parent::__construct();
    }

    protected function configure()
    {
        $this->setName('custom:detrack-order-shipping-label-email-send')
             ->setDescription('Detrack Order shipping label email send');
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $this->emailDetrackLabels->execute();
        $output->writeln('<info>detrack-order-label-email-send-successfully.</info>');
        return Command::SUCCESS;
    }
}
