# Nager.Date SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/nager-date-sdk.svg)](https://packagist.org/packages/sdk-generator/nager-date-sdk)

**Look up public holidays by country and year in PHP without an API key.**

Public holidays by country and year, the next holidays of a country, country information with its borders and the list of available countries from the Nager.Date Community API, with typed answers and no key to manage.

> Unofficial. Not affiliated with, endorsed by or supported by Nager Software Solutions. See [NOTICE.md](NOTICE.md).

## Install

Version `0.5.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/nager-date-sdk:^0.5.0"
```

## Quick start

List public holidays in Spain for 2026. Both path values belong to the same typed parameter object.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \NagerDateSDK\Api\Api\V4\Holidays\ByCountryCodeApi;
use \NagerDateSDK\Path\Api\V4\Holidays\ByCountryCode\ByYear;
use \SDKRuntime\Connector;

$connector = new Connector(ByCountryCodeApi::SERVERS[0]['url'], http_errors: true);

$path = new ByYear(['countryCode' => 'ES', 'year' => 2026]);
$holidays = ByCountryCodeApi::getByCountryCodeAndYear($path, connector: $connector);
foreach ($holidays as $holiday) {
    echo $holiday->date, ' ', $holiday->name, "\n";
}
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 6 calls and their signatures.

## Upgrading from 0.4.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/nager-date-sdk/blob/v0.4.0/README.md) covers the earlier release.

- Import resources from `NagerDateSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\NagerDateSDK\NagerDateSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.

The [holiday status example](docs/OPERATIONS.md#operation-example) distinguishes HTTP 200 from 204 when both responses have empty bodies.

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

6 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `api` | 6 |

## Good to know

- Only the Community API V4 is covered; the deprecated V3 and the Pro API (API key) are not.
- Holiday data is informational: check it against official sources when it matters.
- The public service has its own [terms of use](https://nagerholidays.com/legal/termsofservice).
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://nagerholidays.com/api)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
