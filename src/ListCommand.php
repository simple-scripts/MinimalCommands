<?php

namespace SimpleScripts\MinimalCommands;

use Symfony\Component\Console\Command\ListCommand as SymfonyListCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Replaces the "list" command, which is what a bare "php artisan" runs.
 */
class ListCommand extends SymfonyListCommand
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        if (CommandFilter::enabled()) {
            foreach ($this->getApplication()->all() as $command) {
                if (! CommandFilter::approves($command)) {
                    $command->setHidden();
                }
            }
        }

        return parent::execute($input, $output);
    }
}
