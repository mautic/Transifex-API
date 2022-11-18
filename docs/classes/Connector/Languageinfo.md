## Languageinfo

The `Languageinfo` class is the interface to Transifex' [language info API](https://developers.transifex.com/reference/get_languages-language-id) endpoints.

### Getting a Languageinfo object

An instance of the `Languageinfo` class should be retrieved through the `Transifex` class' `get()` factory.

```php
$languageInfo = $transifex->get(\Mautic\Transifex\Connector\Languageinfo::class);
\assert($languageInfo instanceof \Mautic\Transifex\Connector\Languageinfo);
```

### Get information on a supported language

To retrieve information about a single language from the Transifex API, call the `Languageinfo::getLanguage()` method.

This method has one required parameter:

* The language code to retrieve (string)

```php
$apiResponse = $languageInfo->getLanguage('en-US');
```

### Get information on all supported languages

To retrieve information about all supported languages from the Transifex API, call the `Languageinfo::getLanguages()` method.

```php
$apiResponse = $languageInfo->getLanguages();
```
