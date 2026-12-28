<?php

namespace Simple Scripts\MinimalCommands;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Simple Scripts\MinimalCommands\Commands\MinimalCommandsCommand;

class MinimalCommandsServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('minimalcommands')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_minimalcommands_table')
            ->hasCommand(MinimalCommandsCommand::class);
    }
}
