<?php
declare(strict_types=1);

namespace NagerDateSDK\Api\Api\V4\Holidays;

use \UnexpectedValueException;
use \NagerDateSDK\NagerDateSDK;
use \NagerDateSDK\Collections\PublicHolidayV4DtoArray;
use \NagerDateSDK\DTOs\ProblemDetails;
use \NagerDateSDK\Path\Api\V4\Holidays\ByCountryCode\ByYear;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ByCountryCodeApi extends NagerDateSDK
{
    public static function getByCountryCodeAndYear(
        ByYear $path,
        ?Connector $connector = null,
    ): PublicHolidayV4DtoArray {
        /** @var PublicHolidayV4DtoArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/v4/Holidays/{countryCode}/{year}',
            path: $path,
            auth: [],
            responses: [200 => PublicHolidayV4DtoArray::class, 400 => ProblemDetails::class, 404 => ProblemDetails::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
