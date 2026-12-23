<?php
declare(strict_types=1);

namespace NagerDateSDK\DTO;

use \NagerDateSDK\Collections\ValidationProblemDetailsErrors;
use \SDKRuntime\Attributes\{Format, NullableField};
use \SDKRuntime\Models\DTO;

final class ValidationProblemDetails extends DTO
{
    public ?string $detail;

    public ValidationProblemDetailsErrors $errors;

    public ?string $instance;

    #[Format('int32'), NullableField]
    public ?int $status;

    public ?string $title;

    public ?string $type;
}
