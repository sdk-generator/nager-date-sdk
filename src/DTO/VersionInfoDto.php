<?php
declare(strict_types=1);

namespace NagerDateSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VersionInfoDto extends DTO
{
    #[Required]
    public string $name;

    #[Required]
    public string $version;
}
