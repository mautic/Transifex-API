<?php declare(strict_types=1);

namespace Mautic\Transifex;

use Mautic\Transifex\Exception\InvalidConfigurationException;

/**
 * Base class for interacting with the Transifex API.
 */
final class Transifex implements TransifexInterface
{
    private FactoryInterface $apiFactory;
    private ConfigInterface $config;

    /**
     * @throws InvalidConfigurationException
     */
    public function __construct(FactoryInterface $apiFactory, ConfigInterface $config)
    {
        $config->validate();

        $this->apiFactory = $apiFactory;
        $this->config     = $config;
    }

    public function get(string $connectorFQCN): ApiConnector
    {
        return $this->apiFactory->createApiConnector($connectorFQCN, $this->config);
    }

    public function getConfig() : ConfigInterface
    {
        return $this->config;
    }
}
