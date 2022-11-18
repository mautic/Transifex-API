## Transifex

The `Transifex` class is the package's primary interface and serves as the API factory and allows developers to manage the options used by the API objects and HTTP connector as well as retrieve instances of the API objects.

### Instantiating Transifex

The `Transifex` object should be instantiated directly.

#### Required Arguments

- A `Mautic\Transifex\FactoryInterface` implementation.
- A `Mautic\Transifex\ConfigInterface` implementation.

#### Example 1: Basic Instantiation

```php
use Mautic\Transifex\ApiFactory;
use Mautic\Transifex\Config;
use Mautic\Transifex\Transifex;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UriFactoryInterface;

/*
 * PSR-17 and PSR-18 dependencies necessary to create the ApiFactory
 */

$client = // new ClientInterface(); (any PSR-18 HTTP client)
$requestFactory = // new RequestFactoryInterface(); (any PSR-17 Request factory)
$streamFactory = // new StreamFactoryInterface(); (any PSR-17 Stream factory)
$uriFactory = // new UriFactoryInterface(); (any PSR-17 URI factory)

$apiFactory = new ApiFactory($client, $requestFactory, $streamFactory, $uriFactory);
$config = new Config();
$config->setApiToken('some-api-token');
$config->setOrganization('some-organization');
$config->setProject('some-project');
$transifex = new Transifex($apiFactory, $config);
```

### Retrieving a ApiConnector instance

All API connectors extend the base `ApiConnector` class. API objects are named based on their grouping in the Transifex API documentation. To retrieve an object connecting to the "formats" API endpoints, simply execute this code:

```php
$formats = $transifex->get(\Mautic\Transifex\Connector\Formats::class);
\assert($formats instanceof \Mautic\Transifex\Connector\Formats);
```
