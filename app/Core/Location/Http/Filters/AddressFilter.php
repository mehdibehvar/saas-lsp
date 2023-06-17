<?php

namespace App\Core\Location\Http\Filters;

use App\Core\Location\Entities\Address;
use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;

class AddressFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Address::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->where(function (Builder $query) use ($searchKey) {
            $query->where('receiver_name', 'LIKE', "%$searchKey%")
                ->orWhere('receiver_mobile', 'LIKE', "%$searchKey%")
                ->orWhere('address', 'LIKE', "%$searchKey%")
                ->orWhere('postal_code', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function byUserId(int $id): static
    {
        $this->query->where('user_id', $id);
        return $this;
    }

    public function isVerified(): static
    {
        $this->query->where('is_verified', true);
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
