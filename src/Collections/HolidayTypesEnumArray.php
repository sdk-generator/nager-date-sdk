<?php

declare(strict_types=1);

namespace NagerDateSDK\Collections;

/** @extends \TypedArray\TypedArray<\NagerDateSDK\Enums\HolidayTypesEnum> */
final class HolidayTypesEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \NagerDateSDK\Enums\HolidayTypesEnum::class;
}
