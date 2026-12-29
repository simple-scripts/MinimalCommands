<?php

use Illuminate\Database\Console\Migrations\MigrateCommand;
use Illuminate\Foundation\Console\AboutCommand;
use Illuminate\Foundation\Console\VendorPublishCommand;

return [

    /*
     * Turn command filtering on or off. Ignored when "strict" is true.
     */
    'enabled' => env('MINIMAL_COMMANDS_ENABLED', true),

    /*
     * Force filtering on, no matter what "enabled" or the .env file say.
     */
    'strict' => false,

    /*
     * false: non-approved commands are only hidden from "php artisan".
     * true: non-approved commands are also prevented from running.
     */
    'block' => false,

    /*
     * Approve every command class under "app_namespace_prefix", so your own
     * commands do not need to be listed below. Closure commands in
     * routes/console.php have no class of their own and are not included.
     */
    'allow_all_app_commands' => true,

    'app_namespace_prefix' => 'App\\Console\\Commands\\',

    /*
     * Other approved commands, as fully qualified class names. A full command name
     * such as "inspire" also works, for closure commands that have no class.
     *
     * "list", "help" and "package:discover" are always approved.
     */
    'commands' => [
        AboutCommand::class,
        VendorPublishCommand::class,
        MigrateCommand::class,
    ],

];
