<?php
declare(strict_types=1);

namespace NagerDateSDK\DTOs;

use \NagerDateSDK\Collections\Strings;
use \NagerDateSDK\Collections\PublicHolidayV4Dto\HolidayTypes;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PublicHolidayV4Dto extends DTO
{
    #[Required]
    public string $countryCode;

    #[Required]
    public string $date;

    #[Required]
    public HolidayTypes $holidayTypes;

    #[Required]
    public string $name;

    public bool $nationalHoliday;

    public ?Strings $subdivisionCodes;
}
