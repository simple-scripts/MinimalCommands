<?php

namespace SimpleScripts\MinimalCommands\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use SimpleScripts\MinimalCommands\MinimalCommandsServiceProvider;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            MinimalCommandsServiceProvider::class,
        ];
    }
}
