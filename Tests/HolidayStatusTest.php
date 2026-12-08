<?php

declare(strict_types=1);

namespace SdkTests;

use NagerDateSDK\Client;
use NagerDateSDK\Configuration;
use NagerDateSDK\DTOs\ValidationProblemDetails;
use NagerDateSDK\PathParams\Api\V4\IotHolidays\ByIsoCode\IsToday\ByOffset;
use NagerDateSDK\Resources\Api\V4\IotHolidays\ByIsoCode\IsToday;
use PHPUnit\Framework\TestCase;
use SDKGenerator\Runtime\ApiException;
use SDKGenerator\Runtime\Transport\HttpResponse;
use SDKGenerator\Runtime\Transport\TransportInterface;

final class HolidayStatusTest extends TestCase
{
    public function testTheEmptySuccessResponsesPreserveTheHttpStatus(): void
    {
        foreach ([200, 204] as $status) {
            $resource = $this->resource(new HttpResponse($status, ''));

            $resource->getByOffset($this->offset());

            self::assertSame($status, $resource->lastResponse()?->status);
        }
    }

    public function testTheValidationErrorRemainsTyped(): void
    {
        $resource = $this->resource(new HttpResponse(
            400,
            '{"title":"Invalid input","errors":{"offset":["Invalid offset"]}}',
            ['Content-Type' => 'application/json'],
        ));

        try {
            $resource->getByOffset($this->offset());
            self::fail('Expected an HTTP validation error');
        } catch (ApiException $error) {
            self::assertSame(400, $error->response->status);
            self::assertInstanceOf(ValidationProblemDetails::class, $error->error);
        }
    }

    private function resource(HttpResponse $response): IsToday
    {
        $configuration = new Configuration();
        $configuration->transport = new class($response) implements TransportInterface {
            public function __construct(private HttpResponse $response) {}

            public function send(string $method, string $url, array $headers, ?string $body): HttpResponse
            {
                TestCase::assertSame('GET', $method);
                TestCase::assertSame('https://date.nager.at/api/v4/IotHolidays/AT-1/IsToday/2', $url);
                TestCase::assertNull($body);
                return $this->response;
            }
        };
        return Client::connect($configuration)->resource(IsToday::class);
    }

    private function offset(): ByOffset
    {
        $path = new ByOffset();
        $path->isoCode = 'AT-1';
        $path->offset = 2;
        return $path;
    }
}
