<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Console\AboutCommand;
use Illuminate\Support\Facades\Artisan;
use SimpleScripts\MinimalCommands\Tests\Fixtures\SendReports;

function listedCommands(): string
{
    Artisan::call('list', ['--raw' => true]);

    return Artisan::output();
}

/**
 * Laravel skips console events during tests, so turn them on.
 */
function enableConsoleEvents(): void
{
    $kernel = app(Kernel::class);
    $kernel->rerouteSymfonyCommandEvents();
    $kernel->setArtisan(null);
}

beforeEach(function () {
    config()->set('minimalcommands.commands', [AboutCommand::class]);
});

it('lists only approved commands', function () {
    expect(listedCommands())
        ->toContain('about', 'help', 'list')
        ->not->toContain('make:model', 'env:decrypt');
});

it('approves a command by its full name', function () {
    config()->set('minimalcommands.commands', ['make:model']);

    expect(listedCommands())->toContain('make:model')->not->toContain('about');
});

it('lists everything when turned off', function () {
    config()->set('minimalcommands.enabled', false);

    expect(listedCommands())->toContain('about', 'make:model');
});

it('stays on in strict mode', function () {
    config()->set('minimalcommands.enabled', false);
    config()->set('minimalcommands.strict', true);

    expect(listedCommands())->not->toContain('make:model');
});

it('reads the toggle from the environment', function () {
    $_SERVER['MINIMAL_COMMANDS_ENABLED'] = 'false';

    $config = require __DIR__.'/../config/minimalcommands.php';

    unset($_SERVER['MINIMAL_COMMANDS_ENABLED']);

    expect($config['enabled'])->toBeFalse();
});

it('only hides commands when blocking is off', function () {
    enableConsoleEvents();

    expect(Artisan::call('env'))->toBe(0);
});

it('blocks non-approved commands', function () {
    config()->set('minimalcommands.block', true);
    enableConsoleEvents();

    Artisan::call('env');
})->throws('The command "env" is not approved.');

it('runs approved commands when blocking', function () {
    config()->set('minimalcommands.block', true);
    enableConsoleEvents();

    expect(Artisan::call('about'))->toBe(0);
});

it('approves every app command under the prefix', function (string $prefix) {
    config()->set('minimalcommands.app_namespace_prefix', $prefix);
    config()->set('minimalcommands.block', true);
    enableConsoleEvents();
    app(Kernel::class)->registerCommand(new SendReports);

    expect(listedCommands())->toContain('reports:send')
        ->and(Artisan::call('reports:send'))->toBe(0);
})->with([
    'SimpleScripts\\MinimalCommands\\Tests\\Fixtures\\',
    '\\SimpleScripts\\MinimalCommands\\Tests\\Fixtures',
]);

it('does not approve app commands when that is turned off', function () {
    config()->set('minimalcommands.app_namespace_prefix', 'SimpleScripts\\MinimalCommands\\Tests\\Fixtures\\');
    config()->set('minimalcommands.allow_all_app_commands', false);
    app(Kernel::class)->registerCommand(new SendReports);

    expect(listedCommands())->not->toContain('reports:send');
});

it('does not block when turned off', function () {
    config()->set('minimalcommands.block', true);
    config()->set('minimalcommands.enabled', false);
    enableConsoleEvents();

    expect(Artisan::call('env'))->toBe(0);
});
