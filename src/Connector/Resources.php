<?php declare(strict_types=1);

namespace Mautic\Transifex\Connector;

use Mautic\Transifex\ApiConnector;
use Mautic\Transifex\DTO\PromiseDTO;
use Mautic\Transifex\Exception\InvalidFileTypeException;
use Mautic\Transifex\Exception\MissingFileException;
use Mautic\Transifex\Exception\NotReadyException;
use Mautic\Transifex\Exception\ResponseException;
use Psr\Http\Message\ResponseInterface;
use SplQueue;

/**
 * @link https://developers.transifex.com/reference/post_resources
 */
final class Resources
{
    private ApiConnector $apiConnector;

    public function __construct(ApiConnector $apiConnector)
    {
        $this->apiConnector = $apiConnector;
    }

    public function create(
        string $name,
        string $slug,
        string $fileType
    ): ResponseInterface {
        $endpoint = 'resources';
        $uri      = $this->apiConnector->createUri($endpoint);
        $body     = <<<EOT
    {
        "data": {
            "attributes": {
                "name": "{$name}",
                "slug": "{$slug}"
            },
            "relationships": {
                "i18n_format": {
                    "data": {
                        "type": "i18n_formats",
                        "id": "{$fileType}"
                    }
                },
                "project": {
                    "data": {
                        "type": "projects",
                        "id": "{$this->apiConnector->buildProjectString()}"
                    }
                }
            },
            "type": "{$endpoint}"
        }
    }
EOT;
        $request = $this->apiConnector->createRequest('POST', $uri);
        $request = $request->withBody($this->apiConnector->createStream($body));

        return $this->apiConnector->sendRequest($request);
    }

    /**
     * @see https://developers.transifex.com/reference/delete_resources-resource-id
     */
    public function delete(string $resource): ResponseInterface
    {
        $endpoint = "resources/{$this->apiConnector->buildResourceString($resource)}";
        $uri      = $this->apiConnector->createUri($endpoint);
        $request  = $this->apiConnector->createRequest('DELETE', $uri);

        return $this->apiConnector->sendRequest($request);
    }

    /**
     * @see https://developers.transifex.com/reference/get_resources
     */
    public function getAll(): ResponseInterface
    {
        $query = http_build_query(['filter[project]' => $this->apiConnector->buildProjectString()]);

        return $this->apiConnector->sendRequest($this->apiConnector->createRequest('GET', $this->apiConnector->createUri('resources')->withQuery($query)));
    }

    /**
     * @see https://developers.transifex.com/reference/get_resource-strings
     */
    public function getContent(string $resource): ResponseInterface
    {
        $query = http_build_query(['filter[resource]' => $this->apiConnector->buildResourceString($resource)]);

        return $this->apiConnector->sendRequest($this->apiConnector->createRequest('GET', $this->apiConnector->createUri('resource_strings')->withQuery($query)));
    }

    /**
     * @see https://developers.transifex.com/reference/post_resource-strings-async-uploads
     */
    public function uploadContent(string $resource, string $content, bool $replaceEditedStrings = false): ResponseInterface
    {
        $endpoint             = 'resource_strings_async_uploads';
        $uri                  = $this->apiConnector->createUri($endpoint);
        $content              = base64_encode($content);
        $replaceEditedStrings = $replaceEditedStrings ? 'true' : 'false';
        $body                 = <<<EOT
{
    "data": {
        "attributes": {
            "replace_edited_strings": {$replaceEditedStrings},
            "content": "{$content}",
            "content_encoding": "base64"
        },
        "relationships": {
            "resource": {
                "data": {
                    "type": "resources",
                    "id": "{$this->apiConnector->buildResourceString($resource)}"
                }
            }
        },
        "type": "{$endpoint}"
    }
}
EOT;
        $request = $this->apiConnector->createRequest('POST', $uri);
        $request = $request->withBody($this->apiConnector->createStream($body));

        return $this->apiConnector->sendRequest($request);
    }

    /**
     * Helper method to create a queue of Promisses for further processing.
     *
     * @return SplQueue<PromiseDTO>
     */
    public function getPromisesFromResponse(ResponseInterface $response): SplQueue
    {
        $queue       = new SplQueue();
        $body        = json_decode($response->getBody()->__toString(), true);
        $hasMultiple = isset($body['data'][0]);

        if ($hasMultiple) {
            foreach ($body['data'] as $data) {
                $queue->enqueue(new PromiseDTO($data['id'], $data['links']['self']));
            }
        } else {
            $queue->enqueue(new PromiseDTO($body['data']['id'], $body['data']['links']['self']));
        }

        return $queue;
    }

    /**
     * @param SplQueue<PromiseDTO> $promises
     * @param callable(PromiseDTO, ResponseInterface): void $onSuccess
     * @param callable(PromiseDTO, ResponseException): void $onError
     */
    public function fulfillPromises(SplQueue $promises, callable $onSuccess, callable $onError): void
    {
        $notReady = new SplQueue();

        while (!$promises->isEmpty()) {
            /** @var PromiseDTO $promise */
            $promise = $promises->dequeue();

            try {
                $onSuccess($promise, $this->getPromiseStatus($promise));
            } catch (NotReadyException $notReadyException) {
                $notReady->enqueue($promise);
            } catch (ResponseException $responseException) {
                $onError($promise, $responseException);
            }
        }

        if (!$notReady->isEmpty()) {
            usleep(500000);
            $this->fulfillPromises($notReady, $onSuccess, $onError);
        }
    }

    public function getPromiseStatus(PromiseDTO $promise): ResponseInterface
    {
        $request  = $this->apiConnector->createRequest('GET', $this->apiConnector->createUri($promise->getCheckLink()));
        $response = $this->apiConnector->sendRequest($request);
        $body     = $response->getBody()->__toString();
        $data     = json_decode($body, true);
        $isJson   = json_last_error() === JSON_ERROR_NONE;

        if ($isJson && isset($data['data']['attributes']['status'])) {
            if (in_array($data['data']['attributes']['status'], ['pending', 'processing'])) {
                throw new NotReadyException($request, $response);
            } else if (in_array($data['data']['attributes']['status'], ['failed'])) {
                throw new ResponseException($request, $response);
            }
        }

        return $response;
    }

    /**
     * Helper function that goes through the resources data array (use the getAll() method to get it) and checks if the resource exists.
     */
    public function resourceExists(array $existingResources, string $alias): bool
    {
        foreach ($existingResources as $resource) {
            if ($resource['attributes']['slug'] === $alias) {
                return true;
            }
        }

        return false;
    }
}
