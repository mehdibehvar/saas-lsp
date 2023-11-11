<?php

namespace App\Core\ShortLink\Services\LinkShortener\DTOs;

use App\Exceptions\LSPInvalidData;
use http\Exception\InvalidArgumentException;
use Illuminate\Contracts\Support\Arrayable;

class DomainParams implements Arrayable
{
    public int $page = 1;
    public ?string $search = null;
    public ?string $sort = null;

    /*
     * Construct name
     */
    public static function empty(): self
    {
        return new self;
    }

    public function setSearch(?string $search): self
    {
        $this->search = $search;

        return $this;
    }

    public function setSort(?string $sort): self
    {
        if (!in_array($sort, ['desc', 'asc'])) {
            throw new LSPInvalidData('مقدار ارسالی نامعتبر است.');
        }

        $this->sort = $sort;

        return $this;
    }

    public function setPage(?int $page): self
    {
        $this->page = $page ?? 1;

        return $this;
    }

    public function toArray(): array
    {
        return [
            'search' => $this->search,
            'sort' => $this->sort,
        ];
    }
}
