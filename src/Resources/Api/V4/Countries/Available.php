<?php

declare(strict_types=1);

namespace NagerDateSDK\Resources\Api\V4\Countries;

final class Available extends \NagerDateSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/api/v4/Countries/Available',
        'responseType' => '\\NagerDateSDK\\Collections\\Country\\V4DtoArray',
    ];

    /**
     * Retrieve the complete list of all supported countries
     *
     * This endpoint returns all countries for which public-holiday data is available.
     * Each entry includes the country's name and ISO code.
     */
    public function get(): \NagerDateSDK\Collections\Country\V4DtoArray
    {
        /** @var \NagerDateSDK\Collections\Country\V4DtoArray $result */
        $result = $this->executeInputs(self::operation(self::GET));
        return $result;
    }
}
