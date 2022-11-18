<?php declare(strict_types=1);

namespace Mautic\Transifex;

interface ConfigInterface
{
    public function setBaseUri(string $baseUri): void;

    public function getBaseUri(): string;

    public function setApiToken(string $apiToken): void;

    public function getApiToken(): string;

    public function setOrganization(string $organization): void;

    public function getOrganization(): string;

    public function setProject(string $project): void;

    public function getProject(): string;
}
