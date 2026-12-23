<?php
declare(strict_types=1);

namespace NagerDateSDK\Api;

use \UnexpectedValueException;
use \NagerDateSDK\NagerDateSDK;
use \NagerDateSDK\Collections\GetApiV4HolidaysByCountryCodeByYearResponse200;
use \NagerDateSDK\DTOs\ProblemDetails;
use \NagerDateSDK\Path\CountryCodeYearPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV4HolidaysApi extends NagerDateSDK
{
    public static function getByCountryCodeAndYear(
        CountryCodeYearPath $path,
        ?Connector $connector = null,
    ): GetApiV4HolidaysByCountryCodeByYearResponse200 {
        /** @var GetApiV4HolidaysByCountryCodeByYearResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/v4/Holidays/{countryCode}/{year}',
            path: $path,
            auth: [],
            responses: [200 => GetApiV4HolidaysByCountryCodeByYearResponse200::class, 400 => ProblemDetails::class, 404 => ProblemDetails::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
