<?php

namespace App\Core\General\DTOs;

use App\Core\General\Contracts\EntityFilter;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class APIDTO
{
    private array $with;
    private array $filter;
    private array $columns;
    private array $params;
    private Request $request;

    public static function fromRequest(Request $request): self
    {
        $apiDTO = new self();
        $apiDTO->request = $request;

        $apiDTO->with = json_decode($request->get('with') ?? '', true) ?? [];
        $apiDTO->filter = json_decode($request->get('filter') ?? '', true) ?? [];
        $apiDTO->params = json_decode($request->get('params') ?? '', true) ?? [];
        $columns = json_decode($request->get('columns') ?? '', true) ?? [];
        $apiDTO->columns = empty($columns) ? ['*'] : $columns;

        return $apiDTO;
    }

    public function filterInstance(EntityFilter $entityFilter): Builder
    {
        return $entityFilter
            ->search($this->request->get('s'))
            ->with($this->getWith())
            ->filter($this->getFilter())
            ->cloneQuery();
    }

    public function getWith(): array
    {
        return $this->with;
    }

    public function getFilter(): array
    {
        return $this->filter;
    }

    public function getColumns(): array
    {
        return $this->columns;
    }

    public function getParams(): array
    {
        return $this->columns;
    }
}
