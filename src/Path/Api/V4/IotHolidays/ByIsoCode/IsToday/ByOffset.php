<?php
declare(strict_types=1);

namespace NagerDateSDK\Path\Api\V4\IotHolidays\ByIsoCode\IsToday;

use \SDKRuntime\Attributes\{Format, Length, Range};
use \SDKRuntime\Request\UriParams;

final class ByOffset extends UriParams
{
    #[Length(min: 2)]
    public string $isoCode;

    #[Format('int32'), Range(min: -12, max: 12)]
    public int $offset;
}
