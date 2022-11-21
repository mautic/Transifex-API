<?php declare(strict_types=1);

namespace Mautic\Transifex;

use Mautic\Transifex\Exception\InvalidFileTypeException;
use Mautic\Transifex\Exception\MissingCredentialsException;
use Mautic\Transifex\Exception\MissingFileException;
use Mautic\Transifex\Exception\ResponseException;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UriFactoryInterface;
use Psr\Http\Message\UriInterface;

/**
 * Base API connector class.
 */
abstract class ApiConnector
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
     * Creates the Authorization header for the request
     *
     * @throws MissingCredentialsException if credentials are not set
     */
    protected function createAuthorizationHeader(): string
    {
        if (!$this->config->getApiToken()) {
            throw new MissingCredentialsException('Missing API token API authentication.');
        }

        return "Bearer {$this->config->getApiToken()}";
    }

    /**
     * Create a Request object for the given URI
     *
     * This method will also set the Authorization header for the request
     */
    protected function createRequest(string $method, UriInterface $uri): RequestInterface
    {
        $request = $this->requestFactory->createRequest($method, $uri);
        $request = $request->withHeader('accept', 'application/vnd.api+json');
        $request = $request->withHeader('content-type', 'application/vnd.api+json');

        return $request->withHeader('authorization', $this->createAuthorizationHeader());
    }

    /**
     * @param string[] $query
     */
    protected function createUri(string $endpoint): UriInterface
    {
        return $this->uriFactory->createUri("{$this->config->getBaseUri()}/{$endpoint}");
    }

    /**
     * Update an API endpoint with resource content.
     *
     * @param string $content The content of the resource, this can either be a string of data or a file path
     * @param string $type    The type of content in the $content variable, this should be either string or file
     *
     * @throws InvalidFileTypeException
     * @throws MissingFileException
     */
    protected function updateResource(UriInterface $uri, string $content, string $type): ResponseInterface
    {
        // Verify the content type is allowed
        if (!\in_array($type, ['string', 'file'])) {
            throw new InvalidFileTypeException('The content type must be specified as file or string.');
        }

        $request = $this->createRequest('PUT', $uri);

        if ($type === 'file') {
            if (!\file_exists($content)) {
                throw new MissingFileException(
                    \sprintf('The specified file, "%s", does not exist.', $content)
                );
            }
        } else {
            $content = \json_encode(['content' => $content]);
        }

        $request = $request->withBody($this->streamFactory->createStreamFromFile($content));

        return $this->sendRequest($request);
    }

    /**
     * Send a request to the API.
     *
     * @throws ResponseException if the response is not successful
     */
    protected function sendRequest(RequestInterface $request): ResponseInterface
    {
        $response = $this->client->sendRequest($request);

        if ($response->getStatusCode() >= 400) {
            throw new ResponseException($request, $response);
        }

        return $response;
    }

    protected function buildResourceString(string $resource): string
    {
        return "{$this->buildProjectString()}:r:{$resource}";
    }

    protected function buildProjectString(): string
    {
        return "o:{$this->config->getOrganization()}:p:{$this->config->getProject()}";
    }

    protected function isJson($string): bool
    {
        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE;
     }
}
