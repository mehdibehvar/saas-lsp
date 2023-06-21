<?php

namespace App\Core\General\Contracts;

use Illuminate\Database\Eloquent\Builder;

abstract class Search
{
    protected string $entityName = '';
    protected Builder $query;
    protected array $searchParams = [];

    protected array $searchableFields = [];

    protected function ifParamIsFieldAndValue(string $param): void
    {
        if (str_contains($param, ':')) {
            [$field, $value] = explode(':', $param);

            $this->query->where($field, $value);
        }
    }

    protected function ifParamIsSingleSearch(string $param): void
    {
        if (!str_contains($param, ':') and !str_contains($param, '>') and !str_contains($param, '<') and !str_contains($param, '&')) {
            foreach ($this->searchableFields[$this->entityName] as $field) {
                $this->query->orWhere($field, 'like', "%$param%");
            }
        }
    }

    protected function ifParamsIfBetween($param): void
    {
        if (str_contains($param, '&')) {
            [$column, $values] = explode(':', $param);

            $this->query->whereBetween($column, explode('&', $values));
        }
    }

    protected function ifParamIsGreaterThan($param): void
    {
        if (str_contains($param, '>')) {
            [$column, $value] = explode('>', $param);

            $this->query->where($column, '>', $value);
        }

        if (str_contains($param, '>=')) {
            [$column, $value] = explode('>=', $param);

            $this->query->where($column, '>=', $value);
        }
    }

    protected function ifParamIfLowerThan($param): void
    {
        if (str_contains($param, '<')) {
            [$column, $value] = explode('<', $param);

            $this->query->where($column, '<', $value);
        }

        if (str_contains($param, '<=')) {
            [$column, $value] = explode('<=', $param);

            $this->query->where($column, '<=', $value);
        }
    }
}
