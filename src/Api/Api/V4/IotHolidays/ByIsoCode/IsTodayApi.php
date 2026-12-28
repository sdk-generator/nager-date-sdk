<?php
declare(strict_types=1);

namespace NagerDateSDK\Api\Api\V4\IotHolidays\ByIsoCode;

use \NagerDateSDK\NagerDateSDK;
use \NagerDateSDK\DTOs\ValidationProblemDetails;
use \NagerDateSDK\Path\Api\V4\IotHolidays\ByIsoCode\IsToday\ByOffset;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class IsTodayApi extends NagerDateSDK
{
    public static function getByIsoCodeAndOffset(
        ByOffset $path,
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
