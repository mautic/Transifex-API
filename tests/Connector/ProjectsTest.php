<?php declare(strict_types=1);

namespace Mautic\Transifex\Tests\Connector;

use Mautic\Transifex\Connector\Projects;
use Mautic\Transifex\Exception\InvalidConfigurationException;
use Mautic\Transifex\Tests\ApiConnectorTestCase;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Test class for \Mautic\Transifex\Connector\Projects.
 */
final class ProjectsTest extends ApiConnectorTestCase
{
    /**
     * @testdox createProject() returns a Response object indicating a successful API connection
     */
    public function testCreateProject(): void
    {
        $this->prepareSuccessTest(201);

        // Additional options
        $options = [
            'long_description'   => 'My test project',
            'private'            => true,
            'homepage'           => 'http://www.example.com',
            'trans_instructions' => 'http://www.example.com/instructions.html',
            'tags'               => 'joomla, mautic',
            'maintainers'        => 'joomla',
            'team'               => 'translators',
            'auto_join'          => true,
            'license'            => 'other_open_source',
            'fill_up_resources'  => false,
            'repository_url'     => 'http://www.example.com',
            'organization'       => 'mautic',
            'archived'           => false,
            'type'               => 1,
        ];

        (new Projects($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->createProject(
            'Mautic Transifex',
            'mautic-transifex',
            'Test Project',
            'en_US',
            $options
        );

        $this->assertCorrectRequestAndResponse('/projects', 'POST', 201);
    }

    /**
     * @testdox createProject() returns a Response object indicating a failed API connection
     */
    public function testCreateProjectFailureForABadRequest(): void
    {
        $this->prepareFailureTest();

        (new Projects($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->createProject(
            'Mautic Transifex',
            'mautic-transifex',
            'Test Project',
            'en_US',
            ['repository_url' => 'https://www.mautic.com']
        );

        $this->assertCorrectRequestAndResponse('/projects', 'POST', 500);
    }

    /**
     * @testdox createProject() throws an InvalidConfigurationException when an invalid license is specified
     */
    public function testCreateProjectsBadLicense(): void
    {
        $this->expectException(InvalidConfigurationException::class);

        (new Projects($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->createProject(
            'Mautic Transifex',
            'mautic-transifex',
            'Test Project',
            'en_US',
            ['license' => 'failure']
        );
    }

    /**
     * @testdox createProject() throws an InvalidConfigurationException when required fields are missing
     */
    public function testCreateProjectFailureForMissingFields(): void
    {
        $this->expectException(InvalidConfigurationException::class);

        (new Projects($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->createProject(
            'Mautic Transifex',
            'mautic-transifex',
            'Test Project',
            'en_US'
        );
    }

    /**
     * @testdox deleteProject() returns a Response object indicating a successful API connection
     */
    public function testDeleteProject(): void
    {
        $this->prepareSuccessTest(204);

        (new Projects($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->deleteProject('mautic-transifex');

        $this->assertCorrectRequestAndResponse('/projects/mautic-transifex', 'DELETE', 204);
    }

    /**
     * @testdox deleteProject() returns a Response object indicating a failed API connection
     */
    public function testDeleteProjectFailure(): void
    {
        $this->prepareFailureTest();

        (new Projects($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->deleteProject('mautic-transifex');

        $this->assertCorrectRequestAndResponse('/projects/mautic-transifex', 'DELETE', 500);
    }

    /**
     * @testdox getOrganizationProjects() returns a Response object indicating a successful API connection
     */
    public function testGetOrganizationProjects(): void
    {
        $this->prepareSuccessTest();

        (new Projects($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->getOrganizationProjects('mautic');

        $this->assertCorrectRequestAndResponse('/organizations/mautic/projects');

        $this->assertSame(
            'rest.api.transifex.com',
            $this->client->getRequest()->getUri()->getHost(),
            'The API request did not use the new api subdomain.'
        );
    }

    /**
     * @testdox getOrganizationProjects() returns a Response object indicating a failed API connection
     */
    public function testGetOrganizationProjectsFailure(): void
    {
        $this->prepareFailureTest();

        (new Projects($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->getOrganizationProjects('mautic');

        $this->assertCorrectRequestAndResponse('/organizations/mautic/projects', 'GET', 500);

        $this->assertSame(
            'rest.api.transifex.com',
            $this->client->getRequest()->getUri()->getHost(),
            'The API request did not use the new api subdomain.'
        );
    }

    /**
     * @testdox getProject() returns a Response object indicating a successful API connection
     */
    public function testGetProject(): void
    {
        $this->prepareSuccessTest();

        (new Projects($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->getProject('mautic-transifex', true);

        $this->assertCorrectRequestAndResponse('/projects/mautic-transifex/');

        $this->assertSame(
            'details',
            $this->client->getRequest()->getUri()->getQuery(),
            'The API request did not include the expected query string.'
        );
    }

    /**
     * @testdox getProject() returns a Response object indicating a failed API connection
     */
    public function testGetProjectFailure(): void
    {
        $this->prepareFailureTest();

        (new Projects($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->getProject('mautic-transifex', true);

        $this->assertCorrectRequestAndResponse('/projects/mautic-transifex/', 'GET', 500);
    }

    /**
     * @testdox getProjects() returns a Response object indicating a successful API connection
     */
    public function testGetProjects(): void
    {
        $this->prepareSuccessTest();

        (new Projects($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->getProjects();

        $this->assertCorrectRequestAndResponse('/projects');
    }

    /**
     * @testdox getProjects() returns a Response object indicating a failed API connection
     */
    public function testGetProjectsFailure(): void
    {
        $this->prepareFailureTest();

        (new Projects($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->getProjects();

        $this->assertCorrectRequestAndResponse('/projects', 'GET', 500);
    }

    /**
     * @testdox updateProject() returns a Response object indicating a successful API connection
     */
    public function testUpdateProject(): void
    {
        $this->prepareSuccessTest();

        // Additional options
        $options = [
            'long_description'   => 'My test project',
            'private'            => true,
            'homepage'           => 'http://www.example.com',
            'trans_instructions' => 'http://www.example.com/instructions.html',
            'tags'               => 'joomla, mautic',
            'maintainers'        => 'joomla',
            'team'               => 'translators',
            'auto_join'          => true,
            'license'            => 'other_open_source',
            'fill_up_resources'  => false,
            'repository_url'     => 'http://www.example.com',
            'organization'       => 'mautic',
            'archived'           => false,
            'type'               => 1,
        ];

        (new Projects($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->updateProject('mautic-transifex', $options);

        $this->assertCorrectRequestAndResponse('/projects/mautic-transifex/', 'PUT');
    }

    /**
     * @testdox updateProject() returns a Response object indicating a failed API connection
     */
    public function testUpdateProjectFailure(): void
    {
        $this->prepareFailureTest();

        (new Projects($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->updateProject(
            'mautic-transifex',
            ['long_description' => 'My test project']
        );

        $this->assertCorrectRequestAndResponse('/projects/mautic-transifex/', 'PUT', 500);
    }

    /**
     * @testdox updateProject() throws a RuntimeException when there is no data to send to the API
     */
    public function testUpdateProjectRuntimeException(): void
    {
        $this->expectException(\RuntimeException::class);

        (new Projects($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->updateProject('mautic-transifex', []);
    }

    /**
     * @testdox updateProject() throws an InvalidConfigurationException when an invalid license is specified
     */
    public function testUpdateProjectBadLicense(): void
    {
        $this->expectException(InvalidConfigurationException::class);

        (new Projects($this->client, $this->requestFactory, $this->streamFactory, $this->uriFactory, $this->config))->updateProject('mautic-transifex', ['license' => 'failure']);
    }
}
