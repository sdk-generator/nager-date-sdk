<?php
declare(strict_types=1);

namespace NagerDateSDK\Api;

use \UnexpectedValueException;
use \NagerDateSDK\NagerDateSDK;
use \NagerDateSDK\Collections\GetApiV4CountriesAvailableResponse200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApiV4CountriesAvailableApi extends NagerDateSDK
{
    public static function get(
        ?Connector $connector = null,
    ): GetApiV4CountriesAvailableResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/api/v4/Countries/Available',
            auth: [],
            responses: [200 => GetApiV4CountriesAvailableResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
