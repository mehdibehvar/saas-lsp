<?php

namespace App\Core\General\Contracts;

abstract class GloballySearch
{
    protected int $page = 1;

    protected string $pageName = 'page';

    protected int $perPage;

    public function __construct()
    {
        $this->perPage = config('pagination.default_per_page_for_search_page');
    }

    abstract public function search(string $searchKey);

    public function page(): int
    {
        return $this->page;
    }

    public function setPage(int $page)
    {
        $this->page = $page;

        return $this;
    }

    public function perPage(): int
    {
        return $this->perPage;
    }

    public function setPerPage(int $perPage)
    {
        $this->perPage = $perPage;

        return $this;
    }

    public function pageName(): string
    {
        return $this->pageName;
    }

    public function setPageName(string $pageName)
    {
        $this->pageName = $pageName;

        return $this;
    }
}
