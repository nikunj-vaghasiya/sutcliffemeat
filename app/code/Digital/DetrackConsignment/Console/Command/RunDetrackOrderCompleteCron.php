<?php
namespace Digital\DetrackConsignment\Console\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Digital\DetrackConsignment\Cron\DetrackOrderComplete;

class RunDetrackOrderCompleteCron extends Command
{
    protected $detrackOrderComplete;

    public function __construct(DetrackOrderComplete $detrackOrderComplete)
    {
        $this->detrackOrderComplete = $detrackOrderComplete;
        parent::__construct();
    }

    protected function configure()
    {
        $this->setName('custom:detrack-order-complete')
             ->setDescription('Detrack Order Complete');
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $this->detrackOrderComplete->execute();
        $output->writeln('<info>detrack-order-complete successfully.</info>');
        return Command::SUCCESS;
    }
}
