<?php

namespace App\Modules\Calendar\Http\Filters;

use App\Core\Attribute\Entities\Attribute;
use App\Core\General\Contracts\EntityFilter;
use App\Modules\Calendar\Entities\Occasion;
use App\Modules\Shop\Entities\Product;
use Illuminate\Database\Eloquent\Builder;

class OccasionFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Occasion::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->where(function (Builder $query) use ($searchKey) {
            $query->where('title', 'LIKE', "%$searchKey%");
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

    public function whereNotIn(string $column,array $target=null): static
    {
        if (empty($target) && !is_array($target)){
            return $this;
        }
        $this->query->whereNotIn($column, $target);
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

    public function byUserId(int $id): static
    {
        $this->query->where('user_id', $id);
        return $this;
    }
}
