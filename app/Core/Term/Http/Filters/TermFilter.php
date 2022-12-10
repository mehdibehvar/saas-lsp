<?php

namespace Core\Term\Http\Filters;

use Core\Contracts\EntityFilter;
use Core\Term\Entities\Term;
use Illuminate\Database\Eloquent\Builder;

class TermFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Term::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->where(function (Builder $query) use ($searchKey) {
            $query->where('name_en', 'LIKE', "%$searchKey%")
                ->orWhere('name_fa', 'LIKE', "%$searchKey%")
                ->orWhere('slug', 'LIKE', "%$searchKey%")
                ->orWhere('content', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function with(array|string $relations): static
    {
        $this->query->with($relations);
        return $this;
    }

    public function byType(string $type = null): static
    {
        if (!is_null($type))
            $this->query->where('type', $type);
        return $this;
    }

    public function latest(): static
    {
        $this->query->latest();
        return $this;
    }
}
