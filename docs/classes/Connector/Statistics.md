## Statistics

The `Statistics` class is the interface to Transifex' [statistics API](https://developers.transifex.com/reference/get_resource-language-stats) endpoints.

### Getting a Statistics object

An instance of the `Statistics` class should be retrieved through the `Transifex` class' `get()` factory.

```php
$statistics = $transifex->get(\Mautic\Transifex\Connector\Statistics::class);
\assert($statistics instanceof \Mautic\Transifex\Connector\Statistics);
```

### Get a resource's statistics

To get the resource's statistics, call the `Statistics::getStatistics()` method.

This method has two required parameters:

* The slug for the resource (string)

This method also has one additional optional parameter:

* A language code to filter statistics on (string)

```php
$apiResponse = $statistics->getStatistics();
```
