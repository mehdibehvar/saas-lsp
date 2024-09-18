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
    public ?int $budget = null;
    public ?string $title = null;

    public function __construct(public string $url)
    {
    }

    public function toArray()
    {
        return get_object_vars($this);
    }
}
