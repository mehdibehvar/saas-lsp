<?php

namespace App\Modules\Support\DTOs;

use App\Core\General\Contracts\RichCollectorDTOs;

class CommunityBestTopicsDto implements RichCollectorDTOs
{
    private ?int $id;

    private ?string $slug;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): self
    {
        $this->id = $id;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(?string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }
}
