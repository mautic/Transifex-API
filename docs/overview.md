## Overview

The Transifex API package provides a PHP interface for interacting with the [Transifex API](https://developers.transifex.com/reference/api-introduction).

### Basic Use

The primary interface for interacting with the Transifex package is the [Transifex](classes/Transifex.md) class. This class serves as the API factory and allows developers to manage the options used by the API objects and HTTP connector as well as retrieve instances of the API objects. To create a `Transifex` object, you only need to instantiate it with the appropriate dependencies.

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

[Follow the Transifex documentation on how to get the API Token.](https://developers.transifex.com/reference/api-authentication)

The constructor takes one optional argument which is documented on the [class documentation](classes/Transifex.md) page.

To retrieve an instance of an API object, you would use the `get()` method. API objects are named based on the documented sections of the Transifex API. To retrieve an object that can interface with the "formats" API section, you would use the following code:

```php
$formats = $transifex->get(\Mautic\Transifex\Connector\Formats::class);
\assert($formats instanceof \Mautic\Transifex\Connector\Formats);
```

### API Responses

This package returns a [PSR-7 compatible](https://www.php-fig.org/psr/psr-7/) response created by the underlying [PSR-18 HTTP client](https://www.php-fig.org/psr/psr-18/).

This package is not catching Exceptions thrown by the HTTP client so users implementing this package should implement appropriate error handling mechanisms.
