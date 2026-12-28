<?php
declare(strict_types=1);

namespace NagerDateSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CountryV4Dto extends DTO
{
    #[Required]
    public string $countryCode;

    #[Required]
    public string $name;
}
