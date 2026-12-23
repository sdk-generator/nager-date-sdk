<?php
declare(strict_types=1);

namespace NagerDateSDK\Api;

use \NagerDateSDK\NagerDateSDK;
use \NagerDateSDK\Collections\GetApiV4HolidaysByCountryCodeNextResponse200;
use \NagerDateSDK\DTOs\ProblemDetails;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ApiV4HolidaysNextApi extends NagerDateSDK
{
    public static function getByCountryCode(
        string $countryCode,
        ?Connector $connector = null,
    ): GetApiV4HolidaysByCountryCodeNextResponse200|null {
        /** @var GetApiV4HolidaysByCountryCodeNextResponse200|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/v4/Holidays/{countryCode}/Next',
            path: new UriParams(['countryCode' => $countryCode]),
            auth: [],
            responses: [200 => GetApiV4HolidaysByCountryCodeNextResponse200::class, 204 => null, 404 => ProblemDetails::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
