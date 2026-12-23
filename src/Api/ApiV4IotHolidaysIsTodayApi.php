<?php
declare(strict_types=1);

namespace NagerDateSDK\Api;

use \NagerDateSDK\NagerDateSDK;
use \NagerDateSDK\DTOs\ValidationProblemDetails;
use \NagerDateSDK\Path\IsoCodeOffsetPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV4IotHolidaysIsTodayApi extends NagerDateSDK
{
    public static function getByIsoCodeAndOffset(
        IsoCodeOffsetPath $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::GET,
            uri: '/api/v4/IotHolidays/{isoCode}/IsToday/{offset}',
            path: $path,
            auth: [],
            responses: [200 => null, 204 => null, 400 => ValidationProblemDetails::class],
            connector: self::connection($connector),
        );
    }
}
