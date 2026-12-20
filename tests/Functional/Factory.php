<?php declare(strict_types=1);

namespace Mautic\Transifex\Tests\Functional;

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\HttpFactory;
use Mautic\Transifex\Config;
use Mautic\Transifex\Transifex;

/**
 * Creates the Transifex object with Guzzle client and factories.
 * It takes the configuration from environmental variables provided in the phpunit.xml(.dist) file.
 */
final class Factory
{
    public static function make(): Transifex
    {
        $httpFactory = new HttpFactory();

        return new Transifex(new Client(), $httpFactory, $httpFactory, $httpFactory, Config::fromEnv());
    }
}
