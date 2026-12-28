<?php

declare(strict_types=1);

namespace SdkTests;

use \GuzzleHttp\Psr7\Response;
use \NagerDateSDK\Api\Api\V4\IotHolidays\ByIsoCode\IsTodayApi as IsToday;
use \NagerDateSDK\DTOs\ValidationProblemDetails;
use \NagerDateSDK\Path\Api\V4\IotHolidays\ByIsoCode\IsToday\ByOffset as HolidayPath;
use \PHPUnit\Framework\TestCase;
use \Psr\Http\Message\RequestInterface;
use \SDKClient\Hooks;
use \SDKClient\Transport\Transport;
use \SDKRuntime\{ApiException, Connector};

final class HolidayStatusTest extends TestCase
{
    public function testTheEmptySuccessResponsesPreserveTheHttpStatus(): void
    {
        $statuses = [];
        $hooks = new Hooks(afterResponse: static function (int $status) use (&$statuses): void {
            $statuses[] = $status;
        });

        $this->isToday(new Response(200), $hooks);
        $this->isToday(new Response(204), $hooks);

        self::assertSame([200, 204], $statuses);
    }

    public function testTheValidationErrorRemainsTyped(): void
    {
        $response = new Response(
            400,
            ['Content-Type' => 'application/json'],
            '{"title":"Invalid input","errors":{"offset":["Invalid offset"]}}',
        );

        try {
            $this->isToday($response);
            self::fail('Expected an HTTP validation error');
        } catch (ApiException $error) {
            self::assertSame(400, $error->response->getStatusCode());
            self::assertInstanceOf(ValidationProblemDetails::class, $error->error);
            self::assertSame('Invalid offset', $error->error->errors['offset'][0]);
        }
    }

    private function isToday(Response $response, ?Hooks $hooks = null): void
    {
        $transport = $this->createMock(Transport::class);
        $transport->expects(self::once())->method('send')->willReturnCallback(
            static function (RequestInterface $request) use ($response): Response {
                self::assertSame('GET', $request->getMethod());
                self::assertSame('https://date.nager.at/api/v4/IotHolidays/AT-1/IsToday/2', (string) $request->getUri());
                self::assertSame('', (string) $request->getBody());
                return $response;
            },
        );

        IsToday::getByIsoCodeAndOffset(
            new HolidayPath(['isoCode' => 'AT-1', 'offset' => 2]),
            new Connector(IsToday::SERVERS[0]['url'], http_errors: true, transport: $transport, hooks: $hooks),
        );
    }
}
