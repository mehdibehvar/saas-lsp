<?php

namespace App\Core\Bank\Http\Filters;

use App\Core\Bank\Entities\Bank;
use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;

class BankFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Bank::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->where(function (Builder $query) use ($searchKey) {
            $query->where('bank_name', 'LIKE', "%$searchKey%")
                ->orWhere('bank_code', 'LIKE', "%$searchKey%")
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
}
