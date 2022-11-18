## Formats

The `Formats` class is the interface to Transifex' [formats API](https://developers.transifex.com/reference/get_i18n-formats) endpoints.

### Getting a Formats object

An instance of the `Formats` class should be retrieved through the `Transifex` class' `get()` factory.

```php
$formats = $transifex->get(\Mautic\Transifex\Connector\Formats::class);
\assert($formats instanceof \Mautic\Transifex\Connector\Formats);
```

### Get supported file formats

To retrieve the supported file formats from the Transifex API, call the `Formats::getFormats()` method.

```php
$apiResponse = $formats->getFormats();
```
