<?php declare(strict_types=1);

namespace Mautic\Transifex;

/**
 * Interface defining a Transifex API client.
 */
interface TransifexInterface
{
    /**
     * Factory method to fetch API objects.
     *
     * @template T of ApiConnector
     * 
     * @param class-string<T> $connectorFQCN Name of the API object to retrieve
     * 
     * @return T
     * 
     * @throws Exception\UnknownApiConnectorException
     */
    public function get(string $connectorFQCN): ApiConnector;

    public function getConfig(): ConfigInterface;
}
