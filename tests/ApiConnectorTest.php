<?php declare(strict_types=1);

namespace Mautic\Transifex\Tests;

use Mautic\Transifex\Config;
use Mautic\Transifex\Connector\Formats;
use Mautic\Transifex\Exception\MissingCredentialsException;

/**
 * Test class for \Mautic\Transifex\ApiConnector.
 */
final class ApiConnectorTest extends ApiConnectorTestCase
{
    /**
     * @testdox The API does not connect when API credentials are not available
     */
    public function testApiFailureWhenNoAuthenticationIsSet(): void
    {
        $this->expectException(MissingCredentialsException::class);
        $this->expectExceptionMessage('The API token is required.');

        (new Formats($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, new Config()))->getFormats();
    }

    /**
     * @testdox When a custom base URL is set in the options the API request goes to that URL
     */
    public function testCustomBaseUrlIsUsed(): void
    {
        $this->prepareSuccessTest();

        $this->config->setBaseUri('https://api.transifex.com');

        (new Formats($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->getFormats();

        $this->assertCorrectRequestAndResponse('/i18n_formats');

        $this->assertSame(
            'api.transifex.com',
            $this->client->getRequest()->getUri()->getHost(),
            'The API did not use the right host.'
        );
    }
}
