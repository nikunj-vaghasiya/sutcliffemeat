<?php
namespace Digital\DetrackConsignment\Console\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Digital\DetrackConsignment\Cron\UnpushedOrders;

class RunOrderPush extends Command
{
    protected $UnpushedOrders;

    public function __construct(UnpushedOrders $UnpushedOrders)
    {
        $this->UnpushedOrders = $UnpushedOrders;
        parent::__construct();
    }

    protected function configure()
    {
        $this->setName('custom:order-push-to-detrack')
             ->setDescription('Order Pushed');
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $this->UnpushedOrders->execute();
        $output->writeln('<info>order pushed.</info>');
        return Command::SUCCESS;
    }
}
