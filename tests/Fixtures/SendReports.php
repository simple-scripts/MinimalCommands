<?php

namespace SimpleScripts\MinimalCommands\Tests\Fixtures;

use Illuminate\Console\Command;

class SendReports extends Command
{
    protected $signature = 'reports:send';

    public function handle(): int
    {
        return self::SUCCESS;
    }
}
