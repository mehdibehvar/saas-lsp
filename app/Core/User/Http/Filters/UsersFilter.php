<?php

namespace App\Core\User\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;

class UsersFilter extends EntityFilter
{
    public function __construct($query = null)
    {
        $this->query = $query ?? User::query();
    }

    public function role(?array $role): self
    {
        $this->query->when($role, function (Builder $query) use ($role) {
            $query->whereJsonContains('roles', $role);
        });

        return $this;
    }

    public function search(?string $keyword = null): self
    {
        $this->query->search($keyword);

        return $this;
    }
}
