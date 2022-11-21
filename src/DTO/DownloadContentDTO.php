<?php declare(strict_types=1);

namespace Mautic\Transifex\DTO;

final class DownloadContentDTO
{
    private DownloadDTO $donwloadDto;
    private string $content;

    public function __construct(DownloadDTO $donwloadDto, string $content)
    {
        $this->donwloadDto = $donwloadDto;
        $this->content     = $content;
    }

    public function getDownloadDto(): DownloadDTO
    {
        return $this->donwloadDto;
    }

    public function getContent(): string
    {
        return $this->content;
    }
}
