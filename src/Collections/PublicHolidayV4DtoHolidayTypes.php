<?php
declare(strict_types=1);

namespace NagerDateSDK\Collections;

use \NagerDateSDK\Enums\HolidayTypes;
use \TypedArray\TypedCollection;

final class PublicHolidayV4DtoHolidayTypes extends TypedCollection
{
    protected HolidayTypes $type;
}
