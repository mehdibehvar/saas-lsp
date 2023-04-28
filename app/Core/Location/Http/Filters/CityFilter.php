<?php

namespace App\Core\Location\Http\Filters;

use App\Core\Location\Entities\Address;
use App\Core\General\Contracts\EntityFilter;
use App\Core\Location\Entities\City;
use Illuminate\Database\Eloquent\Builder;

class CityFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = City::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->where(function (Builder $query) use ($searchKey) {
            $query->where('name', 'LIKE', "%$searchKey%")
                ->orWhere('name_en', 'LIKE', "%$searchKey%")
                ->orWhere('id', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function latest(): static
    {
        $this->query->latest();
        return $this;
    }

    public function select(string|array $columns = '*'): static
    {
        $this->query->select($columns);
        return $this;
    }


    public function where(string $column, string $condition, string $target): static
    {
        $this->query->where($column, $condition, $target);
        return $this;
    }

    public function between(string $column, string $start = null, string $end = null): static
    {
        if (!empty($start))
            $this->query->where($column, '>=', $start);
        if (!empty($end))
            $this->query->where($column, '<=', $end);
        return $this;
    }
}
