<?php

namespace App\Core\ShortLink\LinkShortenerService\DTOs;

use App\Core\ShortLink\Enums\ShortLinkSource;

class LinkData
{
    public ?string $slug = null;
    public ?int $domainId = null;
    public ?string $entityType = null;
    public ?int $entityId = null;
    public ?ShortLinkSource $source = null;

    public function __construct(
        public string $url,
        public int    $creatorId
    )
    {
    }

    public function setSlug(?string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }

    public function setEntityType(?string $entityType): self
    {
        $this->entityType = $entityType;

        return $this;
    }

    public function setEntityId(?int $entityId): self
    {
        $this->entityId = $entityId;

        return $this;
    }

    public function setDomainId(?int $domainId): self
    {
        $this->domainId = $domainId;

        return $this;
    }

    public function setSource(?ShortLinkSource $source): self
    {
        $this->source = $source;

        return $this;
    }
}
