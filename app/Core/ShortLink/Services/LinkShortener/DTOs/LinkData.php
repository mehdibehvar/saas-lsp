<?php

namespace App\Core\ShortLink\Services\LinkShortener\DTOs;

use App\Core\ShortLink\Enums\ShortLinkSource;
use Illuminate\Contracts\Support\Arrayable;

class LinkData implements Arrayable
{
    public ?string $slug = null;
    public ?int $domainId = null;
    public ?string $entityType = null;
    public ?int $entityId = null;
    public ?ShortLinkSource $source = null;
    public ?int $creatorId = null;
    public bool $withUtmCampaign = true;

    public function __construct(public string $url)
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

    public function setCreatorId(?int $creatorId): self
    {
        $this->creatorId = $creatorId;

        return $this;
    }

    public function toArray()
    {
        return [
            'url' => $this->url,
            'creatorId' => $this->creatorId,
            'slug' => $this->slug,
            'domainId' => $this->domainId,
            'entityType' => $this->entityType,
            'entityId' => $this->entityId,
            'source' => $this->source,
        ];
    }

    public function setUrl(string $url): self
    {
        $this->url = $url;

        return $this;
    }

    public function withoutUtmCampaign(): self
    {
        $this->withUtmCampaign = false;

        return $this;
    }
}
