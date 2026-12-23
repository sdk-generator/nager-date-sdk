<?php
declare(strict_types=1);

namespace NagerDateSDK\Path;

use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Request\UriParams;

final class IsoCodeOffsetPath extends UriParams
{
    #[Required, Length(min: 2)]
    public string $isoCode;

    #[Required, Format('int32'), Range(min: -12, max: 12)]
    public int $offset;
}
