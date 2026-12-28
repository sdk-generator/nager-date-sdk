<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \NagerDateSDK\Api\Api\V4\Holidays\ByCountryCodeApi;
use \NagerDateSDK\Path\Api\V4\Holidays\ByCountryCode\ByYear;
use \SDKRuntime\Connector;

$connector = new Connector(ByCountryCodeApi::SERVERS[0]['url'], http_errors: true);

$path = new ByYear(['countryCode' => 'ES', 'year' => 2026]);
$holidays = ByCountryCodeApi::getByCountryCodeAndYear($path, connector: $connector);
foreach ($holidays as $holiday) {
    echo $holiday->date, ' ', $holiday->name, "\n";
}
