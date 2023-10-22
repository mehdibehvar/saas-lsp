<?php

namespace App\Core\ShortLink\LinkShortenerService;

class LinkData
{
    public ?string $alias = null;
    public ?int $domainId = null;
    public ?string $entityType = null;
    public ?int $entityId = null;

    public function __construct(
        public string $url,
        public int    $creatorId
    )
    {
    }

    public function setAlias(string $alias): self
    {
        $this->alias = $alias;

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
}
