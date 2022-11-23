<?php declare(strict_types=1);

namespace Mautic\Transifex\Tests\Functional;

use GuzzleHttp\Client;
use Http\Factory\Guzzle\RequestFactory;
use Http\Factory\Guzzle\StreamFactory;
use Http\Factory\Guzzle\UriFactory;
use Mautic\Transifex\Config;
use Mautic\Transifex\Connector\Resources;
use Mautic\Transifex\DTO\PromiseDTO;
use Mautic\Transifex\Exception\ResponseException;
use Mautic\Transifex\Transifex;
use PHPUnit\Framework\Assert;
use PHPUnit\Framework\TestCase;

/**
 * This test is performing live API calls against the Transifex API.
 */
final class ResourceTest extends TestCase
{
    private const RESOURCE_NAME = 'Test Resource';
    private const RESOURCE_SLUG = 'test-resource';

    public function testResourceWorkflow(): void
    {
        $resources = Factory::make()->getConnector(Resources::class);

        // Create a resource
        $response  = $resources->create(self::RESOURCE_NAME, self::RESOURCE_SLUG, 'INI');
        $body      = json_decode($response->getBody()->__toString(), true);

        Assert::assertSame(201, $response->getStatusCode());
        Assert::assertSame(self::RESOURCE_NAME, $body['data']['attributes']['name']);
        Assert::assertSame(self::RESOURCE_SLUG, $body['data']['attributes']['slug']);
        Assert::assertSame('INI', $body['data']['attributes']['i18n_type']);

        // Get the resources
        $response = $resources->getAll();
        $body     = json_decode($response->getBody()->__toString(), true);
        Assert::assertSame(200, $response->getStatusCode());
        Assert::assertCount(1, $body['data'], $response->getBody()->__toString());
        Assert::assertSame(self::RESOURCE_NAME, $body['data'][0]['attributes']['name']);

        // Upload a resource content
        $response = $resources->uploadContent(self::RESOURCE_SLUG, "something=\"Something\"\nsomething.else=\"Something Else\"\n");
        $body     = json_decode($response->getBody()->__toString(), true);
        Assert::assertSame(202, $response->getStatusCode());
        Assert::assertSame('pending', $body['data']['attributes']['status']);

        $promises = $resources->getPromisesFromResponse($response);
        Assert::assertCount(1, $promises);

        usleep(500000); // Give Transifex a 1/2 second so we make 1 request instead of 2.

        $successCounter = 0;

        $resources->fulfillPromises(
            $promises,
            function (PromiseDTO $promise) use (&$successCounter) {
                $successCounter++;
            },
            function (PromiseDTO $promise, ResponseException $exception) {
                $this->fail('Promise could not be fulfilled'. $exception->getMessage());
            }
        );

        Assert::assertSame(1, $successCounter);

        $response = $resources->getContent(self::RESOURCE_SLUG);
        $body    = json_decode($response->getBody()->__toString(), true);
        Assert::assertSame(200, $response->getStatusCode());
        Assert::assertCount(2, $body['data']);
        Assert::assertSame('something', $body['data'][0]['attributes']['key']);
        Assert::assertSame('Something', $body['data'][0]['attributes']['strings']['other']);
        Assert::assertSame('something.else', $body['data'][1]['attributes']['key']);
        Assert::assertSame('Something Else', $body['data'][1]['attributes']['strings']['other']);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        
        $resources = Factory::make()->getConnector(Resources::class);
        Assert::assertSame(204, $resources->delete(self::RESOURCE_SLUG)->getStatusCode());
    }
}
