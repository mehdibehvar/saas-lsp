<?php

namespace App\Core\Media\DTOs;

use Illuminate\Support\Collection;

class MediaValueObjectCollectionResponseDTO
{
    private Collection $mediaValueObjectDTOs;

    public function __construct(
        MediaValueObjectResponseDTO ...$mediaValueObjectDTOs
    )
    {
        $this->mediaValueObjectDTOs = collect($mediaValueObjectDTOs);
    }

    public function getMediaValueObjectDTOs(): Collection
    {
        return $this->mediaValueObjectDTOs;
    }

    public function toArray(): array
    {
        return $this->mediaValueObjectDTOs->map(function ($mediaValueObjectDTO) {
            return $mediaValueObjectDTO->toArray();
        })
            ->filter()
            ->toArray();
    }

    public function toCollection(): Collection
    {
        return $this->mediaValueObjectDTOs->map(function ($mediaValueObjectDTO) {
            return $mediaValueObjectDTO->toObject();
        });
    }
}
