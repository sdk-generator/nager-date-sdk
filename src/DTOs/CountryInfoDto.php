<?php
declare(strict_types=1);

namespace NagerDateSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CountryInfoDto extends DTO
{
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
