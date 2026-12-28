<?php
declare(strict_types=1);

namespace NagerDateSDK\DTOs;

use \NagerDateSDK\Collections\CountryInfoDtoArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CountryInfoWithBordersDto extends DTO
{
    public ?CountryInfoDtoArray $borders;

    #[Required]
    public string $commonName;

    #[Required]
    public string $countryCode;

    #[Required]
    public string $nativeName;

    #[Required]
    public string $officialName;

    #[Required]
    public string $region;
}
