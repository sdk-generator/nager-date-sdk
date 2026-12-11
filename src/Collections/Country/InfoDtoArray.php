<?php

declare(strict_types=1);

namespace NagerDateSDK\Collections\Country;

/** @extends \TypedArray\TypedArray<\NagerDateSDK\DTOs\Country\InfoDto> */
final class InfoDtoArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \NagerDateSDK\DTOs\Country\InfoDto::class;
}
