<?php

namespace SimpleScripts\MinimalCommands;

use Symfony\Component\Console\Command\Command;

class CommandFilter
{
    /**
     * Commands that Artisan and Composer need in order to work at all.
     */
    protected const array ALWAYS_APPROVED = ['list', 'help', 'package:discover'];

    public static function enabled(): bool
    {
        return config('minimalcommands.strict') || config('minimalcommands.enabled');
    }

    public static function approves(Command $command): bool
    {
        $approved = config('minimalcommands.commands', []);

        return in_array($command->getName(), [...self::ALWAYS_APPROVED, ...$approved], true)
            || in_array($command::class, $approved, true)
            || self::isAppCommand($command);
    }

    private static function isAppCommand(Command $command): bool
    {
        $prefix = trim((string) config('minimalcommands.app_namespace_prefix'), '\\');

        return config('minimalcommands.allow_all_app_commands')
            && $prefix !== ''
            && str_starts_with($command::class, $prefix.'\\');
    }
}
