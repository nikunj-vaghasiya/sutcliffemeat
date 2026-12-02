<?php
namespace Digital\DetrackConsignment\Console\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Digital\DetrackConsignment\Cron\OrderConfirmationEmail;

class RunOrderConfirmationEmail extends Command
{
    protected $OrderConfirmationEmail;

    public function __construct(OrderConfirmationEmail $OrderConfirmationEmail)
    {
        $this->OrderConfirmationEmail = $OrderConfirmationEmail;
        parent::__construct();
    }

    protected function configure()
    {
        $this->setName('custom:order-confirmation-email-send')
             ->setDescription('Order Confirmation email send');
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $this->OrderConfirmationEmail->execute();
        $output->writeln('<info>order-confirmation-email-send-successfully.</info>');
        return \Magento\Framework\Console\Cli::RETURN_SUCCESS;
    }
}
