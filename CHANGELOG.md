# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.0] - 2026-12-29

### Added

- Show only approved commands in `php artisan` and `php artisan list`.
- Optionally block commands that are not approved from running (`block`).
- Approve commands by class name or command name (`commands`).
- Approve all of the app's own commands (`allow_all_app_commands` and `app_namespace_prefix`).
- Turn filtering on or off with `enabled` or `MINIMAL_COMMANDS_ENABLED`.
- Force filtering on with `strict`.
- Support for Laravel 13 on PHP 8.4, 8.5 and 8.6.

[Unreleased]: https://github.com/simple-scripts/MinimalCommands/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/simple-scripts/MinimalCommands/releases/tag/v1.0.0
