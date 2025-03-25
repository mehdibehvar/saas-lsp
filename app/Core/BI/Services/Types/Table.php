<?php

namespace App\Core\BI\Services\Types;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Pagination\Paginator;

class Table extends BaseType
{
    public function setHead(array $columns): self
    {
        $this->setOption([
            'head' => $columns
        ]);

        return $this;
    }

    public function setBody(array $rows): self
    {
        $this->setOption([
            'body' => $rows
        ]);

        return $this;
    }

    public function paginate(LengthAwarePaginator|Paginator $collection, string $url): self
    {
        $currentPage = $collection->currentPage();

        $this->nextPage($collection->hasMorePages() ? $url.'?page='.($currentPage + 1) : null);
        $this->pervPage($currentPage > 1 ? $url.'?page='.($currentPage - 1) : null);

        return $this;
    }

    public function nextPage(string $url = null): self
    {
        $this->options['next_page'] = $url;

        return $this;
    }

    public function pervPage(string $url = null): self
    {
        $this->options['perv_page'] = $url;

        return $this;
    }
}