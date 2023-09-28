<?php

namespace App\Core\General\Contracts;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

abstract class EntityFilter
{
    protected Builder $query;

    public function with(array|string $relations = null): self
    {
        if (is_null($relations)) {
            return $this;
        }

        $this->query->with($relations);

        return $this;
    }

    public function withCount(array|string $relations = null): self
    {
        if (is_null($relations)) {
            return $this;
        }
        $this->query->withCount($relations);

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

    public function orderBy($column, $direction = 'desc')
    {
        $this->query->orderBy($column, $direction);

        return $this;
    }

    public function filter(array $keyValues = []): self
    {
        if (empty($keyValues)) {
            return $this;
        }

        foreach ($keyValues as $column => $value) {
            if (method_exists($this, Str::camel($column))) {
                $this->{Str::camel($column)}($value);
            } else {
                $this->query->where($column, $value);
            }
        }

        return $this;
    }


    public function queryParams(array $params = []): self
    {
        if (empty($params)) {
            return $this;
        }

        foreach ($params as $param => $value) {
            if (method_exists($this, Str::camel($param))) {
                $this->{Str::camel($param)}($value);
            }
            if ($param == 's') {
                $this->search($value);
            } elseif (is_array($value)) {
                $this->query->whereIn($param, $value);
            } else {
                $this->query->where($param, $value);
            }
        }

        return $this;
    }

    public function select(array $columns = ['*']): self
    {
        $this->query->select($columns);
        return $this;
    }
}
