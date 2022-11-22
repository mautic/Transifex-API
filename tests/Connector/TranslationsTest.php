<?php declare(strict_types=1);

namespace Mautic\Transifex\Tests\Connector;

use Mautic\Transifex\Connector\Translations;
use Mautic\Transifex\Exception\InvalidFileTypeException;
use Mautic\Transifex\Exception\MissingFileException;
use Mautic\Transifex\Tests\ApiConnectorTestCase;

/**
 * Test class for \Mautic\Transifex\Connector\Translations.
 */
final class TranslationsTest extends ApiConnectorTestCase
{
    /**
     * @testdox getTranslation() returns a Response object indicating a successful API connection
     */
    public function testGetTranslation(): void
    {
        $this->prepareSuccessTest();

        (new Translations($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->getTranslation('mautic', 'mautic-transifex', 'en_US', 'default');

        $this->assertCorrectRequestAndResponse('/api/2/project/mautic/resource/mautic-transifex/translation/en_US');

        $this->assertSame(
            'mode=default&file',
            $this->client->getRequest()->getUri()->getQuery(),
            'The API request did not include the expected query string.'
        );
    }

    /**
     * @testdox getTranslation() returns a Response object indicating a failed API connection
     */
    public function testGetTranslationFailure(): void
    {
        $this->prepareFailureTest();

        (new Translations($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->getTranslation('mautic', 'mautic-transifex', 'en_US', 'default');

        $this->assertCorrectRequestAndResponse('/api/2/project/mautic/resource/mautic-transifex/translation/en_US', 'GET', 500);
    }
}
