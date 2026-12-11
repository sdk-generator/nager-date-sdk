<?php

declare(strict_types=1);

namespace NagerDateSDK\Resources\Api\V4\Holidays\ByCountryCode;

final class Next extends \NagerDateSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/api/v4/Holidays/{countryCode}/Next',
        'success' => [
            200,
            204,
        ],
        'errorResponses' => [
            404 => [
                'type' => '\\NagerDateSDK\\DTOs\\ProblemDetails',
                'schemaNullable' => false,
            ],
        ],
        'responseTypes' => [
            200 => [
                'type' => '\\NagerDateSDK\\Collections\\PublicHolidayV4DtoArray',
                'schemaNullable' => false,
            ],
            204 => [
                'type' => null,
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * Retrieve all upcoming public holidays occurring within the next 365 days for a given country
     *
     * The list includes only future holidays relative to the current date and is useful for forecasting, event planning, and applications that provide forward-looking holiday insights.
     */
    public function get(string $countryCode): ?\NagerDateSDK\Collections\PublicHolidayV4DtoArray
    {
        /** @var ?\NagerDateSDK\Collections\PublicHolidayV4DtoArray $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['countryCode' => $countryCode]);
        return $result;
    }
}
