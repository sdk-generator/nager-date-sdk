<?php
declare(strict_types=1);

namespace NagerDateSDK\Collections\PublicHolidayV4Dto;

use \NagerDateSDK\Enums\HolidayTypes as EnumsHolidayTypes;
use \TypedArray\TypedCollection;

final class HolidayTypes extends TypedCollection
{
    protected EnumsHolidayTypes $type;
}
