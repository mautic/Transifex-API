<?php declare(strict_types=1);

namespace Mautic\Transifex\Tests\Functional;

use GuzzleHttp\Client;
use Http\Factory\Guzzle\RequestFactory;
use Http\Factory\Guzzle\StreamFactory;
use Http\Factory\Guzzle\UriFactory;
use Mautic\Transifex\Config;
use Mautic\Transifex\Transifex;
use Mautic\Transifex\Connector\Resources;
use PHPUnit\Framework\TestCase;

/**
 * Creates the Transifex object with Guzzle client and factories.
 * It takes the configuration from environmental variables provided in the phpunit.xml(.dist) file.
 */
final class Factory
{
    public static function make(): Transifex
    {
        return new Transifex(new Client(), new RequestFactory(), new StreamFactory(), new UriFactory(), Config::fromEnv());
    }
}