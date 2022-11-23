<?php declare(strict_types=1);

namespace Mautic\Transifex;

use Mautic\Transifex\Exception\MissingCredentialsException;
use Mautic\Transifex\Exception\ResponseException;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\StreamInterface;
use Psr\Http\Message\UriFactoryInterface;
use Psr\Http\Message\UriInterface;

final class ApiConnector
{
    protected ClientInterface $client;
    protected RequestFactoryInterface $requestFactory;
    protected StreamFactoryInterface $streamFactory;
    protected UriFactoryInterface $uriFactory;
    protected ConfigInterface $config;

    public function __construct(
        ClientInterface $client,
        RequestFactoryInterface $requestFactory,
        StreamFactoryInterface $streamFactory,
        UriFactoryInterface $uriFactory,
        ConfigInterface $config
    ) {
        $config->validate();

        $this->client         = $client;
        $this->requestFactory = $requestFactory;
        $this->streamFactory  = $streamFactory;
        $this->uriFactory     = $uriFactory;
        $this->config         = $config;
    }

    /**
     * Create a Request object for the given URI
     *
     * This method will also set the Authorization header for the request
     */
    public function createRequest(string $method, UriInterface $uri): RequestInterface
    {
        $request = $this->requestFactory->createRequest($method, $uri);
        $request = $request->withHeader('accept', 'application/vnd.api+json');
        $request = $request->withHeader('content-type', 'application/vnd.api+json');

        return $request->withHeader('authorization', $this->createAuthorizationHeader());
    }

    public function createUri(string $endpoint): UriInterface
    {
        if (substr($endpoint, 0, strlen($this->config->getBaseUri())) === $this->config->getBaseUri()) {
            $link = $endpoint;
        } else {
            $link = "{$this->config->getBaseUri()}/{$endpoint}";
        }

        return $this->uriFactory->createUri($link);
    }

    public function createStream(string $content): StreamInterface
    {
        return $this->streamFactory->createStream($content);
    }

    /**
     * Send a request to the API.
     *
     * @throws ResponseException if the response is not successful
     */
    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $response = $this->client->sendRequest($request);

        if ($response->getStatusCode() >= 400) {
            throw new ResponseException($request, $response);
        }

        return $response;
    }

    public function buildResourceString(string $resource): string
    {
        return "{$this->buildProjectString()}:r:{$resource}";
    }

    public function buildProjectString(): string
    {
        return "o:{$this->config->getOrganization()}:p:{$this->config->getProject()}";
    }

    /**
     * Creates the Authorization header for the request
     *
     * @throws MissingCredentialsException if credentials are not set
     */
    private function createAuthorizationHeader(): string
    {
        if (!$this->config->getApiToken()) {
            throw new MissingCredentialsException('Missing API token API authentication.');
        }

        return "Bearer {$this->config->getApiToken()}";
    }
}
