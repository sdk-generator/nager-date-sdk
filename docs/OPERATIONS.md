# Nager.Date SDK for PHP: operations

## DTO imports

In the Runtime 4 preview, named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`CountryInfoDto`](../src/DTOs/CountryInfoDto.php) in this SDK.

```php
use \NagerDateSDK\DTOs\CountryInfoDto;
```

## Runtime 4 preview

The IoT holiday check returns `void`. Both success responses have empty bodies. HTTP 200 means today is a holiday and HTTP 204 means it is a regular day. Observe the status on the connector used for this call.

```php
use \NagerDateSDK\Api\Api\V4\IotHolidays\ByIsoCode\IsTodayApi as IsToday;
use \NagerDateSDK\Path\Api\V4\IotHolidays\ByIsoCode\IsToday\ByOffset as HolidayPath;
use \SDKClient\Hooks;
use \SDKRuntime\Connector;

$status = null;
$connector = new Connector(
    IsToday::SERVERS[0]['url'],
    http_errors: true,
    hooks: new Hooks(afterResponse: static function (int $code) use (&$status): void {
        $status = $code;
    }),
);

$path = new HolidayPath(['isoCode' => 'AT-1', 'offset' => 2]);
IsToday::getByIsoCodeAndOffset($path, $connector);
$isHoliday = $status === 200;
```

See the [generated API classes](../src/Api) and [offline tests](../Tests/HolidayStatusTest.php).

## Runtime 3 operations for 0.4.0

6 operations. Each is a static method of a facade class (`NagerDateSDK\...`); configure the SDK once with `NagerDateAPISDK::configure()`, then call them. The same operations are available on a connection object: `Client::connect($configuration)->resource(ResourceClass::class)`.

| Operation | HTTP | Path | Call |
| --- | --- | --- | --- |
| Retrieve the complete list of all supported countries | GET | `/api/v4/Countries/Available` | `Api\V4\Countries\Available::get()` |
| Retrieves detailed information about a specific country | GET | `/api/v4/Countries/{countryCode}` | `Api\V4\Countries::getByCountryCode($countryCode)` |
| Retrieve upcoming public holidays within the next 365 days for a country | GET | `/api/v4/Holidays/{countryCode}/Next` | `Api\V4\Holidays\ByCountryCode\Next::get($countryCode)` |
| Retrieve the list of all public holidays for the specified year and country | GET | `/api/v4/Holidays/{countryCode}/{year}` | `Api\V4\Holidays\ByCountryCode::getByYear($path)` |
| Check whether today is a holiday in a country or subdivision | GET | `/api/v4/IotHolidays/{isoCode}/IsToday/{offset}` | `Api\V4\IotHolidays\ByIsoCode\IsToday::getByOffset($path)` |
| Retrieve the current version information of the Nager.Date library | GET | `/api/v4/Versions` | `Api\V4\Versions::get()` |

Use `new ByYear(countryCode: 'ES', year: 2026)` for the holiday list as shown in the [quick start](../README.md#quick-start).

`getByOffset()` returns `void`. Read the status on the resource after calling it. HTTP `200` reports a holiday and `204` reports a regular day.

```php
use NagerDateSDK\Client;
use NagerDateSDK\Configuration;
use NagerDateSDK\PathParams\Api\V4\IotHolidays\ByIsoCode\IsToday\ByOffset;
use NagerDateSDK\Resources\Api\V4\IotHolidays\ByIsoCode\IsToday;

$resource = Client::connect(new Configuration())->resource(IsToday::class);
$resource->getByOffset(new ByOffset(isoCode: 'AT-1', offset: 2));
$status = $resource->lastResponse()?->status;
```
