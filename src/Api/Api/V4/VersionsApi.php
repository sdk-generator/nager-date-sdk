<?php
declare(strict_types=1);

namespace NagerDateSDK\Api\Api\V4;

use \UnexpectedValueException;
use \NagerDateSDK\NagerDateSDK;
use \NagerDateSDK\DTOs\VersionInfoDto;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class VersionsApi extends NagerDateSDK
{
    public static function get(
        ?Connector $connector = null,
    ): VersionInfoDto {
        /** @var VersionInfoDto $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/v4/Versions',
            auth: [],
            responses: [200 => VersionInfoDto::class, 500 => 'mixed'],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
