<?php

namespace App\Core\ShortLink\Services\LinkShortener\DTOs;

use Illuminate\Contracts\Support\Arrayable;

class FilterParams implements Arrayable
{
    private ?string $searchKey = null;
    // by (in:title,alias,url) null for all.
    private ?string $by = null;
    // ids comma separated
    private ?string $ids = null;
    /*
     * status (int|in:0,1,2,3,4,5,6)
     * 0 or null for all
     * 1 for active
     * 2 for pending
     * 3 for deactivate
     * 4 for suspended
     * 5 for expired
     */
    private ?int $status = null;
    private ?int $space = null;
    private ?int $domain = null;
    private bool $favorites = false;
    /*
     * sort (string|in:desc,asc,max,min)
     * max for maximum clicks
     * min for minimum clicks
     */
    private ?string $sort = null;

    public function setSearchKey(?string $searchKey): self
    {
        $this->searchKey = $searchKey;

        return $this;
    }

    public function setBy(?string $by): self
    {
        $this->by = $by;

        return $this;
    }

    public function setIds(?string $ids): self
    {
        $this->ids = $ids;

        return $this;
    }

    public function setStatus(?int $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function setSpace(?int $space): self
    {
        $this->space = $space;

        return $this;
    }

    public function setDomain(?int $domain): self
    {
        $this->domain = $domain;

        return $this;
    }

    public function setFavorites(bool $favorites): self
    {
        $this->favorites = $favorites;

        return $this;
    }

    public function setSort(?string $sort): self
    {
        $this->sort = $sort;

        return $this;
    }

    public function toArray()
    {
        return [
            'searchKey' => $this->searchKey,
            'by' => $this->by,
            'ids' => $this->ids,
            'status' => $this->status,
            'space' => $this->space,
            'domain' => $this->domain,
            'favorites' => $this->favorites,
            'sort' => $this->sort,
        ];
    }
}
