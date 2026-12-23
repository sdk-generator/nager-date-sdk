<?php
declare(strict_types=1);

namespace NagerDateSDK\Path;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\UriParams;

final class CountryCodeYearPath extends UriParams
{
    #[Required]
    public string $countryCode;

    #[Required, Format('int32')]
    public int $year;
}
