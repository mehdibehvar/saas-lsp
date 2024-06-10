<?php

namespace App\Core\ShortLink\Services\LinkStatistics\DTO;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

class ShortLinkStatisticsCollectionDTO implements Arrayable
{
    private Collection $items;

    public function __construct(
        ShortLinkStatisticsDTO ...$items
    )
    {
        $this->items = new Collection($items);
    }

    public function toArray(): array
    {
        return $this->items->map(function ($item) {
            return $item->toArray();
        })->toArray();
    }

    public function toCollection(): Collection
    {
        return $this->items->map(function ($item) {
            return $item->toCollection();
        });
    }
}
