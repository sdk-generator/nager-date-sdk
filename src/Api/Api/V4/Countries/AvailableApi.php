<?php
declare(strict_types=1);

namespace NagerDateSDK\Api\Api\V4\Countries;

use \UnexpectedValueException;
use \NagerDateSDK\NagerDateSDK;
use \NagerDateSDK\Collections\CountryV4DtoArray;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AvailableApi extends NagerDateSDK
{
    public static function get(
        ?Connector $connector = null,
    ): CountryV4DtoArray {
        return self::call(
            method: Methods::GET,
            uri: '/api/v4/Countries/Available',
            auth: [],
            responses: [200 => CountryV4DtoArray::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
