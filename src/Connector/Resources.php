<?php declare(strict_types=1);

namespace Mautic\Transifex\Connector;

use Mautic\Transifex\ApiConnector;
use Mautic\Transifex\Exception\InvalidFileTypeException;
use Mautic\Transifex\Exception\MissingFileException;
use Psr\Http\Message\ResponseInterface;

/**
 * @link https://developers.transifex.com/reference/post_resources
 */
final class Resources extends ApiConnector
{
    public function createResource(
        string $name,
        string $slug,
        string $fileType
    ): ResponseInterface {
        $endpoint = 'resources';
        $uri      = $this->createUri($endpoint);
        $body     = <<<EOT
    {
        "data": {
            "attributes": {
                "name": "{$name}",
                "slug": "{$slug}"
            },
            "relationships": {
                "base": {
                    "data": {
                        "type": "resources"
                    }
                },
                "i18n_format": {
                    "data": {
                        "type": "i18n_formats",
                        "id": "{$fileType}"
                    }
                },
                "project": {
                    "data": {
                        "type": "projects",
                        "id": "{$this->buildProjectString()}"
                    }
                }
            },
            "type": "{$endpoint}"
        }
    }
EOT;
        $request  = $this->createRequest('POST', $uri);
        $request  = $request->withBody($this->streamFactory->createStream($body));

        return $this->sendRequest($request);
    }

    /**
     * @see https://developers.transifex.com/reference/get_resources
     */
    public function getResources(): ResponseInterface
    {
        $query = http_build_query(['filter[project]' => $this->buildProjectString()]);

        return $this->client->sendRequest($this->createRequest('GET', $this->createUri('resources')->withQuery($query)));
    }

    /**
     * @see https://developers.transifex.com/reference/post_resource-strings-async-uploads
     *
     * @throws InvalidFileTypeException
     * @throws MissingFileException
     */
    public function updateResourceContent(string $resource, string $content, bool $replaceEditedStrings = false): ResponseInterface
    {
        $endpoint             = 'resource_strings_async_uploads';
        $uri                  = $this->createUri($endpoint);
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
                    "id": "{$this->buildResourceString($resource)}"
                }
            }
        },
        "type": "{$endpoint}"
    }
}
EOT;
        $request = $this->createRequest('POST', $uri);
        $request = $request->withBody($this->streamFactory->createStream($body));

        return $this->sendRequest($request);
    }
}
