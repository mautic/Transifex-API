<?php declare(strict_types=1);

namespace Mautic\Transifex\Tests;

use Mautic\Transifex\ApiConnector;
use Mautic\Transifex\Connector\Resources;
use Mautic\Transifex\Exception\UnknownApiConnectorException;
use Mautic\Transifex\FactoryInterface;
use Mautic\Transifex\Transifex;

final class TransifexTest extends ApiConnectorTestCase
{
    public function testGettingAConnectorThatExists(): void
    {
        $this->assertInstanceOf(
            Resources::class,
            $this->transifex->getConnector(Resources::class)
        );
    }

    public function testGettingAConnectorThatDoesNotExist(): void
    {
        $this->expectException(UnknownApiConnectorException::class);
        $this->transifex->getConnector('unicorn');
    }

    public function testGetApiConnector(): void
    {
        $this->assertInstanceOf(
            ApiConnector::class,
            $this->transifex->getApiConnector(Resources::class)
        );
    }
}
