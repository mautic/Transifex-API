<?php declare(strict_types=1);

namespace Mautic\Transifex\Connector;

use Mautic\Transifex\ApiConnector;
use Mautic\Transifex\ConfigInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UriFactoryInterface;

/**
 * Transifex API Organizations class.
 *
 * @link https://docs.transifex.com/api/organizations
 */
final class Organizations extends ApiConnector
{
    public function __construct(
        ClientInterface $client,
        RequestFactoryInterface $requestFactory,
        StreamFactoryInterface $streamFactory,
        UriFactoryInterface $uriFactory,
        ConfigInterface $config
    ) {
        parent::__construct($client, $requestFactory, $streamFactory, $uriFactory, $config);
    }

    /**
     * Get the organizations the authenticated user belongs to.
     *
     * @return ResponseInterface
     */
    public function getOrganizations(): ResponseInterface
    {
        return $this->client->sendRequest($this->createRequest('GET', $this->createUri('organizations')));
    }
}
