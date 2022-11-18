<?php declare(strict_types=1);

namespace Mautic\Transifex\Connector;

use Mautic\Transifex\ApiConnector;
use Psr\Http\Message\ResponseInterface;

/**
 * @see https://developers.transifex.com/reference/get_resource-language-stats
 */
final class Statistics extends ApiConnector
{
    /**
     * Get statistics on a specified resource.
     *
     * @return ResponseInterface
     */
    public function getStatistics(string $resource, string $lang = ''): ResponseInterface
    {
        $query = ['filter[resource]' => $this->buildResourceString($resource)];

        if ($lang) {
            $query['filter[language]'] = "l:{$lang}";
        }

        return $this->client->sendRequest($this->createRequest('GET', $this->createUri('resource_language_stats', $query)));
    }
}
