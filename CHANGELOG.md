# Changelog

## [0.5.0] — 2026-12-28

- **Breaking change.** Regenerate [all 6 operations](docs/OPERATIONS.md#operation-index) with SDK Generator 6.0.0. This release requires SDK Runtime 5, SDK Client 0.2 and Typed Array 2.
- Replace the previous configuration with `SDKRuntime\Connector` and import resources from `NagerDateSDK\Api`. See the [quick start](README.md#quick-start) and [upgrade notes](README.md#upgrading-from-040).
- Update [DTO imports](docs/OPERATIONS.md#dto-imports). Named types follow the schema and inline types follow the route.
- Pass `HolidayPath` to `getByIsoCodeAndOffset()` and read the empty response status with `Hooks::afterResponse`. HTTP 400 still carries a typed `ValidationProblemDetails`. See the [Runtime 5 holiday status check](docs/OPERATIONS.md#operation-example).

## [0.4.0]

Regenerated the six Community API operations with sdk-generator 4.0.0. Requires `sdk-generator/sdk-runtime ^3.0.0` and `sdk-generator/typed-array ^1.5.0`.

Pass the country and year to `new ByYear(countryCode: 'ES', year: 2026)`. For the IoT holiday check pass the subdivision and offset to `new ByOffset(isoCode: 'AT-1', offset: 2)`. These path values are now required at construction. The IoT response is still available through `lastResponse()` on the resource. See the [operations catalog](docs/OPERATIONS.md).

## [0.3.0] — 2026-12-08

Regenerated from the same API contract with sdk-generator 3.0.0 and requires `sdk-generator/sdk-runtime ^2.1.0`. Operations now take separate body, query, header and cookie arguments where the contract declares them. Review signatures and generated input classes when upgrading. The [input migration guide](https://github.com/sdk-generator/sdk-generator/blob/v3.0.0/docs/SEPARATE_INPUTS.md) lists the new locations and examples.

## [0.2.0] — 2026-12-04

**Breaking: the runtime namespace is now `SDKGenerator\Runtime`** (it was `Dmorenof\SdkRuntime`). Requires `sdk-generator/sdk-runtime` `^2.0.0`. The SDK's own namespace (`NagerDateSDK\`) and its classes are unchanged, so code that only uses them keeps working. Code that names runtime classes directly (for example `ApiException`, `Security\SecurityCredentials` or `Transport\RetryPolicy`) changes `Dmorenof\SdkRuntime\` to `SDKGenerator\Runtime\`. No behavior change. Checked: sdk-generator 2.0.0 generates exactly this `src/` from `contract/`.

## [0.1.2] — 2026-12-03

New package name: `sdk-generator/nager-date-sdk`. The repository moved to the [sdk-generator](https://github.com/sdk-generator) organization; install it with `composer require sdk-generator/nager-date-sdk`. The package declares `replace: dmorenof/nager-date-sdk`, and `dmorenof/nager-date-sdk` is abandoned in favour of the new name. Requires `sdk-generator/sdk-runtime` `^1.15.0` (the new name of `dmorenof/sdk-runtime`). The namespace and the code are unchanged.

## [0.1.1] — 2026-11-25

Regenerated with sdk-generator 1.15.4: every collection and map says what it holds in its PHPDoc, so static analysis knows the type of each item (`$holiday->name` is no longer an error at PHPStan max, and the quick start needs no `assert`). Requires `dmorenof/sdk-runtime` `^1.14.1`. Nothing changes at run time.

## [0.1.0] — 2026-11-25

First version, generated with sdk-generator 1.15.3 on sdk-runtime 1.14.0 from the contract in `contract/` (the Community API V4 of Nager.Date, two small edits listed in `NOTICE.md`). Checked against the contract (strict generation, PHPStan at the maximum level, serialization of requests) and run against the live service: the version, the available countries, a country, the holidays of a year, the next holidays and a 404.
