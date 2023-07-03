<?php

namespace App\Core\Term\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use Illuminate\Database\Eloquent\Builder;

class TermFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Term::query();
    }

    public function search(string $searchKey = null): static
    {
        if (empty($searchKey) or is_null($searchKey)) {
            return $this;
        }

        $this->query->where(function (Builder $query) use ($searchKey) {
            $query->where('name_en', 'LIKE', "%$searchKey%")
                ->orWhere('name_fa', 'LIKE', "%$searchKey%")
                ->orWhere('slug', 'LIKE', "%$searchKey%")
                ->orWhere('content', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function byType(string $type = null): static
    {
        if (!is_null($type) and !is_null(TermType::tryFrom($type)))
            $this->query->where('type', $type);
        return $this;
    }

    public function isParent(): static
    {
        $this->query->where('parent_id', '=', null);
        return $this;
    }

    public function byModule(string $module = null): static
    {
        if (!is_null($module) and !is_null(TermModule::tryFrom($module)))
            $this->query->where('module', $module);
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
}
