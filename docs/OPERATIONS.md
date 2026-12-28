# Nager.Date SDK for PHP: operations

[All 6 operations](#operation-index) are available under `NagerDateSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`CountryInfoDto`](../src/DTOs/CountryInfoDto.php) in this SDK.

```php
use \NagerDateSDK\DTOs\CountryInfoDto;
```

## Operation example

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

## Operation index

| Operation | HTTP | Path | Method under `NagerDateSDK\Api` |
| --- | --- | --- | --- |
| Retrieve the complete list of all supported countries | GET | `/api/v4/Countries/Available` | [`Api\V4\Countries\AvailableApi::get()`](../src/Api/Api/V4/Countries/AvailableApi.php#L14) |
| Retrieves detailed information about a specific country | GET | `/api/v4/Countries/{countryCode}` | [`Api\V4\CountriesApi::getByCountryCode()`](../src/Api/Api/V4/CountriesApi.php#L15) |
| Retrieve upcoming public holidays within the next 365 days for a country | GET | `/api/v4/Holidays/{countryCode}/Next` | [`Api\V4\Holidays\ByCountryCode\NextApi::getByCountryCode()`](../src/Api/Api/V4/Holidays/ByCountryCode/NextApi.php#L15) |
| Retrieve the list of all public holidays for the specified year and country | GET | `/api/v4/Holidays/{countryCode}/{year}` | [`Api\V4\Holidays\ByCountryCodeApi::getByCountryCodeAndYear()`](../src/Api/Api/V4/Holidays/ByCountryCodeApi.php#L16) |
| Check whether today is a holiday in a country or subdivision | GET | `/api/v4/IotHolidays/{isoCode}/IsToday/{offset}` | [`Api\V4\IotHolidays\ByIsoCode\IsTodayApi::getByIsoCodeAndOffset()`](../src/Api/Api/V4/IotHolidays/ByIsoCode/IsTodayApi.php#L14) |
| Retrieve the current version information of the Nager.Date library | GET | `/api/v4/Versions` | [`Api\V4\VersionsApi::get()`](../src/Api/Api/V4/VersionsApi.php#L14) |
