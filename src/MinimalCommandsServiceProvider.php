<?php

namespace SimpleScripts\MinimalCommands;

use Illuminate\Console\Events\CommandStarting;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Event;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Symfony\Component\Console\Exception\RuntimeException;

class MinimalCommandsServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('minimalcommands')
            ->hasConfigFile()
            ->hasCommand(ListCommand::class);
    }

    public function packageBooted(): void
    {
        Event::listen(function (CommandStarting $event) {
            if (! CommandFilter::enabled() || ! config('minimalcommands.block')) {
                return;
            }

            $command = $this->app->make(Kernel::class)->all()[$event->command] ?? null;

            if (! $command || ! CommandFilter::approves($command)) {
                throw new RuntimeException("The command \"{$event->command}\" is not approved. See config/minimalcommands.php.");
            }
        });
    }
}
