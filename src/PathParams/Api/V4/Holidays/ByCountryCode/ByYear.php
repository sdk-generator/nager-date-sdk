<?php

declare(strict_types=1);

namespace NagerDateSDK\PathParams\Api\V4\Holidays\ByCountryCode;

final class ByYear extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'countryCode',
        'year',
    ];

    protected const array VALIDATION = [
        'year' => [
            'format' => 'int32',
        ],
    ];

    public string $countryCode;
    public int $year {
        set {
            $this->assigning('year', $value);
            $this->year = $value;
        }
    }

    public function __construct(string $countryCode, int $year)
    {
        $this->countryCode = $countryCode;
        $this->year = $year;
        $this->validateLevel('request');
    }
}
