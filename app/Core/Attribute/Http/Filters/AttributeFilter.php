<?php

namespace App\Core\Attribute\Http\Filters;

use App\Core\Attribute\Entities\Attribute;
use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;

class AttributeFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Attribute::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->where(function (Builder $query) use ($searchKey) {
            $query->where('name_fa', 'LIKE', "%$searchKey%")
                ->orWhere('name_en', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function byEntity(?string $entity): static
    {
        if (!empty($entity))
            $this->query->where('entity', $entity);
        return $this;
    }

    public function byCategoryId(?int $categoryId): static
    {
        if (!empty($categoryId)) {
            $this->query->whereHas('categories', function ($q) use ($categoryId) {
                return $q->where('term_id', $categoryId);
            });
        }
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
