# MinimalCommands

Keep `php artisan` short. This Laravel package shows only the commands you approve and can also stop every other command from running.

**Why install it?** Laravel's command list is long, and your app's own commands get buried in it. MinimalCommands gives your team a clean menu of just the commands that matter, and with blocking on, it helps stop an accidental `migrate:fresh` or `db:wipe` before it runs.

- [Requirements](#requirements)
- [Using the package in your app](#using-the-package-in-your-app)
- [Configuration](#configuration)
- [Testing it in your app](#testing-it-in-your-app)
- [Project setup](#project-setup) (working on this package)
- [Project testing](#project-testing)

## Requirements

- PHP 8.4, 8.5 or 8.6
- Laravel 13
- Composer 2

## Using the package in your app

Run these in your Laravel app.

### 1. Install the package

```bash
composer require simple-scripts/minimalcommands
```

The service provider is discovered automatically.

#### Installing from source

To try unreleased changes, point Composer at a local checkout:

```bash
composer config repositories.minimalcommands path /path/to/minimalcommands
composer require simple-scripts/minimalcommands:@dev
```

Or at the Git repository:

```bash
composer config repositories.minimalcommands vcs https://github.com/simple-scripts/MinimalCommands
composer require simple-scripts/minimalcommands:dev-main
```

### 2. Publish the config

```bash
php artisan vendor:publish --tag=minimalcommands-config
```

### 3. Approve your commands

Your own commands are approved already: `allow_all_app_commands` is `true`, so every command class under `App\Console\Commands\` is included, subfolders too. You only need to list other commands, such as Laravel's or a package's.

Edit `config/minimalcommands.php`:

```php
'allow_all_app_commands' => true,

'app_namespace_prefix' => 'App\\Console\\Commands\\',

'commands' => [
    Illuminate\Foundation\Console\AboutCommand::class,
    Illuminate\Database\Console\Migrations\MigrateCommand::class,
    'inspire', // closure command, by name
],
```

To pick your own commands one by one, set `allow_all_app_commands` to `false` and list their classes in `commands`.

To find the class behind a command, run this with the command's name while `block` is `false`:

```bash
php artisan tinker --execute="echo get_class(Artisan::all()['migrate:status']);"
```

If you published the config before `allow_all_app_commands` existed, it still applies with its default of `true`. Add the two keys to your file to change them.

## Configuration

| Key | Default | What it does |
| --- | --- | --- |
| `enabled` | `true` | Turns filtering on or off. Can be set with `MINIMAL_COMMANDS_ENABLED` |
| `strict` | `false` | When `true`, filtering is always on and `enabled` / `.env` are ignored |
| `block` | `false` | `false` only hides commands. `true` also prevents them from running |
| `allow_all_app_commands` | `true` | Approves every command class under `app_namespace_prefix` |
| `app_namespace_prefix` | `App\Console\Commands\` | Namespace of your app's commands |
| `commands` | `about`, `vendor:publish`, `migrate` | Other approved commands |

To turn filtering off on your machine, add this to `.env`:

```dotenv
MINIMAL_COMMANDS_ENABLED=false
```

`list`, `help` and `package:discover` are always approved. Composer runs `package:discover` after every install.

If you cache your config, run `php artisan config:cache` again after any change. To do that with `block` on, approve `Illuminate\Foundation\Console\ConfigCacheCommand::class` first.

### What `block` and `strict` change

Neither one changes what `php artisan` lists, so with the other settings at their defaults you will not see a difference there.

- `block` changes what happens when you **run** a command that is not approved. `php artisan env` prints the environment when `block` is `false` and fails when it is `true`.
- `strict` only matters when something tries to turn filtering **off**: `MINIMAL_COMMANDS_ENABLED=false` in `.env`, or `'enabled' => false`. It does not turn on `block`.

### Before you turn on `block`

Blocking applies to every run of a command, not only the ones you type. Approve everything that your app and tooling rely on, such as:

- Deploy scripts: `migrate`, `config:cache`, `route:cache`, `optimize`
- Background processes: `queue:work`, `schedule:run`, `schedule:finish`
- Composer scripts: `vendor:publish`, `key:generate`
- Local development: `serve`, `tinker`
- `Artisan::call()` in your application code

### Limits

- This keeps people from running commands by accident. It is not a security boundary: anyone who can edit the config or `.env` can turn it off.
- Only `php artisan` and `php artisan list` are filtered. Asking for a namespace, such as `php artisan make`, can still show hidden commands.
- A command that calls another command with `$this->call()` is not blocked.
- Blocking does not apply while your app's tests run.

## Testing it in your app

After installing and publishing the config:

1. Run `php artisan`. Only your app commands, the approved commands, `help`, `list` and `package:discover` appear.
2. Set `MINIMAL_COMMANDS_ENABLED=false` in `.env` and run `php artisan`. Every command appears.
3. Remove that line and set `'block' => true` in the config.
4. Run `php artisan about`. It runs.
5. Run `php artisan env`. It fails with `The command "env" is not approved.`
6. Set `'strict' => true`, add `MINIMAL_COMMANDS_ENABLED=false` to `.env` and run `php artisan env` again. It still fails.

Then put `block` and `strict` back to the values you want.

## Project setup

For working on the package itself, not needed to use it.

```bash
git clone https://github.com/simple-scripts/MinimalCommands.git
cd MinimalCommands
composer install
```

| File | Purpose |
| --- | --- |
| `config/minimalcommands.php` | Settings and the approved command list |
| `src/CommandFilter.php` | Decides whether filtering is on and whether a command is approved |
| `src/ListCommand.php` | Replaces `list` to hide non-approved commands |
| `src/MinimalCommandsServiceProvider.php` | Registers the above and blocks commands |

## Project testing

The tests use [Orchestra Testbench](https://github.com/orchestral/testbench), so no Laravel app is needed.

```bash
composer test      # Pest tests
composer analyse   # PHPStan static analysis
composer format    # Pint code style (changes files)
```

To try the commands by hand inside Testbench:

```bash
vendor/bin/testbench list
```

Laravel does not fire console events while tests run, so a test that expects a command to be blocked has to turn them on. See `enableConsoleEvents()` in `tests/CommandFilterTest.php`.

## License

The MIT License (MIT). See [License File](LICENSE.md).

