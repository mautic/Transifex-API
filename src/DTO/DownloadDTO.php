<?php declare(strict_types=1);

namespace Mautic\Transifex\DTO;

final class DownloadDTO
{
    private string $id;
    private string $language;
    private string $resource;
    private string $filePath;

    public function __construct(string $id, string $language, string $resource, string $filePath)
    {
        $this->id       = $id;
        $this->language = $language;
        $this->resource = $resource;
        $this->filePath = $filePath;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getLanguage(): string
    {
        return $this->language;
    }

    public function getResource(): string
    {
        return $this->resource;
    }

    public function getFilePath(): string
    {
        return $this->filePath;
    }
}
