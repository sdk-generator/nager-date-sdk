<?php

declare(strict_types=1);

namespace NagerDateSDK\Collections\Country;

/** @extends \TypedArray\TypedArray<\NagerDateSDK\DTOs\Country\V4Dto> */
final class V4DtoArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \NagerDateSDK\DTOs\Country\V4Dto::class;
}
