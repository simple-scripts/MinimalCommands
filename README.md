# A Laravel package to limit the amount of commands visible

[![Latest Version on Packagist](https://img.shields.io/packagist/v/simple-scripts/minimalcommands.svg?style=flat-square)](https://packagist.org/packages/simple-scripts/minimalcommands)
[![GitHub Tests Action Status](https://github.com/spatie/package-minimalcommands-laravel/actions/workflows/run-tests.yml/badge.svg)](https://github.com/simple-scripts/minimalcommands/actions?query=workflow%3Arun-tests+branch%3Amain)
[![GitHub Code Style Action Status](https://github.com/spatie/package-minimalcommands-laravel/actions/workflows/fix-php-code-style-issues.yml/badge.svg)](https://github.com/simple-scripts/minimalcommands/actions?query=workflow%3A"Fix+PHP+code+style+issues"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/simple-scripts/minimalcommands.svg?style=flat-square)](https://packagist.org/packages/simple-scripts/minimalcommands)

This is where your description should go. Limit it to a paragraph or two. Consider adding a small example.

## Support us

[<img src="https://spatie.be/github-ad-image/MinimalCommands.jpg" width="419px" />](https://spatie.be/github-ad-click/MinimalCommands)

We invest a lot of resources into creating [best in class open source packages](https://spatie.be/open-source). You can support us by [buying one of our paid products](https://spatie.be/open-source/support-us).

We highly appreciate you sending us a postcard from your hometown, mentioning which of our package(s) you are using. You'll find our address on [our contact page](https://spatie.be/about-us). We publish all received postcards on [our virtual postcard wall](https://spatie.be/open-source/postcards).

## Installation

You can install the package via composer:

```bash
composer require simple-scripts/minimalcommands
```

You can publish and run the migrations with:

```bash
php artisan vendor:publish --tag="minimalcommands-migrations"
php artisan migrate
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="minimalcommands-config"
```

This is the contents of the published config file:

```php
return [
];
```

Optionally, you can publish the views using

```bash
php artisan vendor:publish --tag="minimalcommands-views"
```

## Usage

```php
$minimalCommands = new Simple Scripts\MinimalCommands();
echo $minimalCommands->echoPhrase('Hello, Simple Scripts!');
```

## Testing

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [-](https://github.com/simple-scripts)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
