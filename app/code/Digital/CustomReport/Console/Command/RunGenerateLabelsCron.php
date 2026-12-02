<?php
namespace Digital\CustomReport\Console\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Digital\CustomReport\Cron\GenerateLabels;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\App\State;

class RunGenerateLabelsCron extends Command
{
    /**
     * Configure the command
     */
    protected function configure()
    {
        $this->setName('custom:generate-label')
            ->setDescription('Manually run the GenerateLabels cron job');
        parent::configure();
    }

    /**
     * Execute the command
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        try {
            // Get the Object Manager
            $objectManager = ObjectManager::getInstance();

            // Use ObjectManager to get the State instance and set the area code
            /** @var State $state */
            $state = $objectManager->get(State::class);
            $state->setAreaCode('adminhtml');  // Set the area code to 'adminhtml'

            $output->writeln("Cron starting");

            // Create the GenerateLabels instance using ObjectManager
            /** @var GenerateLabels $generateLabels */
            $generateLabels = $objectManager->create(GenerateLabels::class);

            // Execute the cron job logic
            $generateLabels->execute();

            $output->writeln("Cron Ended");

            return Command::SUCCESS;

        } catch (\Exception $e) {
            // Catch any exception and output the error message
            $output->writeln("<error>Error: {$e->getMessage()}</error>");
            return Command::FAILURE;
        }
    }
}
