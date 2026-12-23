<?php
declare(strict_types=1);

namespace NagerDateSDK\Collections;

use \NagerDateSDK\DTOs\CountryV4Dto;
use \TypedArray\TypedCollection;

final class GetApiV4CountriesAvailableResponse200 extends TypedCollection
{
    protected CountryV4Dto $type;
}
