<?php declare(strict_types=1);

namespace Mautic\Transifex\Tests;

use Mautic\Transifex\ApiFactory;
use Mautic\Transifex\Config;
use Mautic\Transifex\Connector\Formats;
use Mautic\Transifex\Exception\UnknownApiConnectorException;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UriFactoryInterface;

/**
 * Test class for \Mautic\Transifex\ApiFactory.
 */
final class ApiFactoryTest extends TestCase
{
    /**
     * @var MockObject|ClientInterface
     */
    private $client;

    /**
     * @var MockObject|RequestFactoryInterface
     */
    private $requestFactory;

    /**
     * @var MockObject|StreamFactoryInterface
     */
    private $streamFactory;

    /**
     * @var MockObject|UriFactoryInterface
     */
    private $uriFactory;

    private ApiFactory $object;

    private Config $config;

    protected function setUp(): void
    {
        $this->client         = $this->createMock(ClientInterface::class);
        $this->requestFactory = $this->createMock(RequestFactoryInterface::class);
        $this->streamFactory  = $this->createMock(StreamFactoryInterface::class);
        $this->uriFactory     = $this->createMock(UriFactoryInterface::class);
        $this->config         = new Config();

        $this->config->setApiToken('some-api-token');
        $this->config->setOrganization('some-organization');
        $this->config->setProject('some-project');

        $this->object = new ApiFactory($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory);
    }

    /**
     * @testdox get() throws an UnknownApiConnectorException for a non-existing object
     */
    public function testGetFake(): void
    {
        $this->expectException(UnknownApiConnectorException::class);

        $this->object->createApiConnector('fake', $this->config);
    }

    /**
     * @testdox get() with the "Formats::class" parameter returns an instance of the Formats object
     */
    public function testGetFormats(): void
    {
        $this->assertInstanceOf(
            Formats::class,
            $this->object->createApiConnector(Formats::class, $this->config)
        );
    }
}
