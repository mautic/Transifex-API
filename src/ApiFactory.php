<?php declare(strict_types=1);

namespace Mautic\Transifex;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UriFactoryInterface;

/**
 * Factory class responsible for creating Transifex API objects.
 */
final class ApiFactory implements FactoryInterface
{
    private ClientInterface $client;
    private RequestFactoryInterface $requestFactory;
    private StreamFactoryInterface $streamFactory;
    private UriFactoryInterface $uriFactory;

    public function __construct(
        ClientInterface $client,
        RequestFactoryInterface $requestFactory,
        StreamFactoryInterface $streamFactory,
        UriFactoryInterface $uriFactory
    ) {
        $this->client         = $client;
        $this->requestFactory = $requestFactory;
        $this->streamFactory  = $streamFactory;
        $this->uriFactory     = $uriFactory;
    }

    public function createApiConnector(string $connectorFQCN, ConfigInterface $config): ApiConnector
    {
        if (!class_exists($connectorFQCN)) {
            throw new Exception\UnknownApiConnectorException(sprintf('The API connector "%s" does not exist.', $connectorFQCN));
        }

        return new $connectorFQCN($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $config);
    }
}
