<?php

namespace Simple Scripts\MinimalCommands\Commands;

use Illuminate\Console\Command;

class MinimalCommandsCommand extends Command
{
    public $signature = 'minimalcommands';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
