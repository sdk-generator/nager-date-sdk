<?php
declare(strict_types=1);

namespace NagerDateSDK\DTOs;

use \SDKRuntime\Attributes\{Format, NullableField};
use \SDKRuntime\Models\DTO;

final class ProblemDetails extends DTO
{
    public ?string $detail;

    public ?string $instance;

    #[Format('int32'), NullableField]
    public ?int $status;

    public ?string $title;

    public ?string $type;
}
