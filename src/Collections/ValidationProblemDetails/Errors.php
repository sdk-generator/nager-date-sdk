<?php
declare(strict_types=1);

namespace NagerDateSDK\Collections\ValidationProblemDetails;

use \NagerDateSDK\Collections\Strings;
use \TypedArray\TypedMap;

final class Errors extends TypedMap
{
    protected Strings $type;
}
