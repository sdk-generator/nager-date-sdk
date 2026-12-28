<?php
declare(strict_types=1);

namespace NagerDateSDK\Api\Api\V4;

use \UnexpectedValueException;
use \NagerDateSDK\NagerDateSDK;
use \NagerDateSDK\DTOs\{CountryInfoWithBordersDto, ProblemDetails};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CountriesApi extends NagerDateSDK
{
    public static function getByCountryCode(
        string $countryCode,
        ?Connector $connector = null,
    ): CountryInfoWithBordersDto {
        /** @var CountryInfoWithBordersDto $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/api/v4/Countries/{countryCode}',
            path: new UriParams(['countryCode' => $countryCode]),
            auth: [],
            responses: [200 => CountryInfoWithBordersDto::class, 404 => ProblemDetails::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
