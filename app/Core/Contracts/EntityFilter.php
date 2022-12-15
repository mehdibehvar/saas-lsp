<?php

namespace Core\Contracts;

use Illuminate\Database\Eloquent\Builder;

abstract class EntityFilter
{
    protected Builder $query;

    public function with(array $relations): self
    {
        $this->query->with($relations);

        return $this;
    }

    public function get($columns = ['*'])
    {
        return $this->query->get($columns);
    }

    public function paginate($perPage = null, $columns = ['*'], $pageName = 'page', $page = null)
    {
        return $this->query->paginate($perPage, $columns, $pageName, $page);
    }

    public function cloneQuery()
    {
        return clone $this->query;
    }

    public function with(array|string $relations): static
    {
        $this->query->with($relations);
        return $this;
    }
}
