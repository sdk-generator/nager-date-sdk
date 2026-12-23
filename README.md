# Nager.Date SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/nager-date-sdk.svg)](https://packagist.org/packages/sdk-generator/nager-date-sdk)

**Public holidays of 200+ countries as typed PHP, no API key.**

Public holidays by country and year, the next holidays of a country, country information with its borders and the list of available countries from the Nager.Date Community API, with typed answers and no key to manage.

> Unofficial. Not affiliated with, endorsed by or supported by Nager Software Solutions. See [NOTICE.md](NOTICE.md).

## Runtime 4 preview

Import [`CountryInfoDto`](docs/OPERATIONS.md#dto-imports) from `NagerDateSDK\DTOs`.

See the [Runtime 4 holiday status check](docs/OPERATIONS.md#runtime-4-preview) for this branch. The rest of this guide describes version 0.4.0 on Runtime 3.

## Why this SDK

- Free Community API without a key: install and call.
- Holidays are typed models (date, name, national or regional, types as an enum).
- **Generated from the contract, never edited by hand.** `src/` is produced from `contract/nager-date.json` by [sdk-generator](https://github.com/sdk-generator/sdk-generator) on top of the shared [sdk-runtime](https://github.com/sdk-generator/sdk-runtime): when the contract changes you regenerate, you do not patch.
- **Typed end to end.** The six operations use typed path inputs and return DTOs or typed collections where the API supplies a body. The IoT holiday check reports its result through the HTTP status.
- **One way to fail.** An HTTP answer the contract does not declare as success is an `ApiException` that keeps the raw response and, when the API documents it, the decoded error as a model. Network failures keep their own type.
- **Production controls included.** PSR-18 HTTP client (Guzzle by default), timeouts (30 s / 10 s by default), retries with `Retry-After`, redirect policy, middleware and per-environment servers, all in one `Configuration` object.

## Install

PHP 8.4 or a later PHP 8 release.

```bash
composer require sdk-generator/nager-date-sdk
```

## Quick start

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use NagerDateSDK\Api\V4\Holidays\ByCountryCode;
use NagerDateSDK\Configuration;
use NagerDateSDK\NagerDateAPISDK;
use NagerDateSDK\PathParams\Api\V4\Holidays\ByCountryCode\ByYear;

$configuration = new Configuration();
NagerDateAPISDK::configure($configuration);

$year = new ByYear(countryCode: 'ES', year: 2026);

foreach (ByCountryCode::getByYear($year) as $holiday) {
    echo $holiday->date, ' ', $holiday->name, "\n";
}
```

The same example is in [examples/quickstart.php](examples/quickstart.php). Every operation is listed in [docs/OPERATIONS.md](docs/OPERATIONS.md).

Required path values are passed to the `PathParams` constructor for operations with multiple path parameters. Operations with one path parameter accept its scalar value. See the [operations catalog](docs/OPERATIONS.md) for each signature.

## What it covers

6 operations. The biggest areas:

| Area | Operations |
| --- | --- |
| `api` | 6 |

## Handling errors

```php
use SDKGenerator\Runtime\ApiException;

try {
    // ... any call from the quick start
} catch (ApiException $e) {
    echo $e->response->status, "\n";   // the HTTP status
    echo $e->response->body, "\n";     // the raw body, always kept
    var_dump($e->error);                // the decoded error model, when the API documents one
}
```

## Configuration

`Configuration` is the only place to set anything: `baseUrl`, `securityCredentials`, `headers`, `timeout`, `connectTimeout`, `retryPolicy`, `redirectPolicy`, `middleware`, `httpClient` (any PSR-18 client), `serverVariables`. Use `Client::connect($configuration)` instead of the static facades when you need several independent connections.

## Good to know

- Only the Community API V4 is covered; the deprecated V3 and the Pro API (API key) are not.
- Holiday data is informational: check it against official sources when it matters.
- The public service has its own [terms of use](https://nagerholidays.com/legal/termsofservice).
- The public SDK follows the API contract. Pin a compatible version and review the changelog before upgrading.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://nagerholidays.com/api)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
