<?php declare(strict_types=1);

namespace Mautic\Transifex;

/**
 * Interface defining a factory responsible for creating Transifex API objects.
 */
interface FactoryInterface
{
    /**
     * Factory method to create API connectors.
     *
     * @template T of ApiConnector
     * 
     * @param class-string<T> $connectorFQCN
     * 
     * @return T
     * 
     * @throws Exception\UnknownApiConnectorException
     */
    public function createApiConnector(string $connectorFQCN, ConfigInterface $config): ApiConnector;
}
