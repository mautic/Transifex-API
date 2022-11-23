<?php declare(strict_types=1);

namespace Mautic\Transifex\DTO;

/**
 * Holds an ID of an asynchronous task that needs to be polled for the result.
 */
final class PromiseDTO
{
    private string $id;
    private string $checkLink;

    public function __construct(string $id, string $checkLink)
    {
        $this->id        = $id;
        $this->checkLink = $checkLink;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getCheckLink(): string
    {
        return $this->checkLink;
    }
}
