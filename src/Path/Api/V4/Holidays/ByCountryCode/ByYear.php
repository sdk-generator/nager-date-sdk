<?php
declare(strict_types=1);

namespace NagerDateSDK\Path\Api\V4\Holidays\ByCountryCode;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class ByYear extends UriParams
{
    public string $countryCode;

    #[Format('int32')]
    public int $year;
}
