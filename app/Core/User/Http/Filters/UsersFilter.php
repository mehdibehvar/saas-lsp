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
        $this->query->when($keyword, function (Builder $query) use ($keyword) {
            $query->orWhere('id', 'like', "%$keyword%")
                ->orWhere('mobile', 'like', "%$keyword%")
                ->orWhere('email', 'like', "%$keyword%")
                ->orWhere('display_name', 'like', "%$keyword%")
                ->orWhere('real_name', 'like', "%$keyword%")
                ->orWhere('slug', 'like', "%$keyword%")
                ->orWhere('city', 'like', "%$keyword%");
        });

        return $this;
    }
}
