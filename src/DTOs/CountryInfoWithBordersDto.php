<?php
declare(strict_types=1);

namespace NagerDateSDK\DTOs;

use \NagerDateSDK\Collections\CountryInfoWithBordersDtoBorders;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CountryInfoWithBordersDto extends DTO
{
    public ?CountryInfoWithBordersDtoBorders $borders;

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
