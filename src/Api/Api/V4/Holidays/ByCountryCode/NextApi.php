<?php
declare(strict_types=1);

namespace NagerDateSDK\Api\Api\V4\Holidays\ByCountryCode;

use \NagerDateSDK\NagerDateSDK;
use \NagerDateSDK\Collections\PublicHolidayV4DtoArray;
use \NagerDateSDK\DTOs\ProblemDetails;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class NextApi extends NagerDateSDK
{
    public static function getByCountryCode(
        string $countryCode,
        ?Connector $connector = null,
    ): PublicHolidayV4DtoArray|null {
        /** @var PublicHolidayV4DtoArray|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/v4/Holidays/{countryCode}/Next',
            path: new UriParams(['countryCode' => $countryCode]),
            auth: [],
            responses: [200 => PublicHolidayV4DtoArray::class, 204 => null, 404 => ProblemDetails::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
