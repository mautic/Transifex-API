<?php declare(strict_types=1);

namespace Mautic\Transifex\Connector;

use Mautic\Transifex\ApiConnector;
use Mautic\Transifex\DTO\DownloadContentDTO;
use Mautic\Transifex\DTO\DownloadDTO;
use Mautic\Transifex\Exception\NotReadyException;
use Mautic\Transifex\Exception\ResponseException;
use Psr\Http\Message\ResponseInterface;
use SplQueue;

/**
 * @see https://developers.transifex.com/reference/post_resource-translations-async-downloads
 * @see https://developers.transifex.com/reference/api-asynchronous-processing
 */
final class Translations extends ApiConnector
{
    public function getDownloadDTO(string $resource, string $language, string $filePath): DownloadDTO
    {
        $response = json_decode((string) $this->getDownloadAsyncResponse($resource, $language)->getBody(), true);

        return new DownloadDTO($response['data']['id'], $language, $resource, $filePath);
    }

    public function getDownloadAsyncResponse(string $resource, string $lang): ResponseInterface
    {
        $endpoint = 'resource_translations_async_downloads';
        $uri      = $this->createUri($endpoint);
        $body     = <<<EOT
{
     "data": {
          "relationships": {
               "language": {
                    "data": {
                        "type": "languages",
                        "id": "l:{$lang}"
                    }
               },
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
        $request  = $this->createRequest('POST', $uri);
        $request  = $request->withBody($this->streamFactory->createStream($body));

        return $this->sendRequest($request);
    }

    /**
     * @param SplQueue<DownloadDTO> $donwloadIds
     */
    public function downloadTranslations(SplQueue $donwloadIds, callable $onDownloadSuccess): void
    {
        $notReadyIds = new SplQueue();

        while (!$donwloadIds->isEmpty()) {
            /** @var DownloadDTO $downloadDto */
            $downloadDto = $donwloadIds->dequeue();

            try {
                $onDownloadSuccess(new DownloadContentDTO($downloadDto, $this->getTranslationContentById($downloadDto)));
            } catch (NotReadyException $notReadyException) {
                $notReadyIds->enqueue($downloadDto);
            }
        }

        if (!$notReadyIds->isEmpty()) {
            usleep(500000);
            $this->downloadTranslations($notReadyIds, $onDownloadSuccess);
        }
    }

    public function getTranslationContentById(DownloadDTO $downloadDto): string
    {
        $request  = $this->createRequest('GET', $this->createUri("resource_translations_async_downloads/{$downloadDto->getId()}"));
        $response = $this->sendRequest($request);
        $body     = $response->getBody()->getContents();

        if ($this->isJson($body) && !isset($response['status'])) {
            if (in_array(['pending', 'processing'], $response['status'])) {
                throw new NotReadyException($request, $response);
            }
            throw new ResponseException($request, $response);
        }

        return $body;
    }

    public function updateTranslation(
        string $project,
        string $resource,
        string $lang,
        string $content,
        string $type = 'string'
    ): ResponseInterface {
        return $this->updateResource(
            $this->createUri("/api/2/project/$project/resource/$resource/translation/$lang"),
            $content,
            $type
        );
    }
}
