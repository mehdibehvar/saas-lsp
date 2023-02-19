<?php

namespace App\Core\Persona\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Persona\Entities\Persona;
use Illuminate\Database\Eloquent\Builder;

class PersonaFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Persona::query();
    }

    public function status($status): static
    {
        $this->query->when($status, function (Builder $query) use ($status) {
            $query->where('is_active', '=', (int) $status);
        });

        return $this;
    }

    public function search(string $searchKey = null): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where('id', 'LIKE', "%$searchKey%")
                ->where('name', 'LIKE', "%$searchKey%")
                ->orWhere('description', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
