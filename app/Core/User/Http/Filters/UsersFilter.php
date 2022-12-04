<?php

namespace Core\User\Http\Filters;

use Core\Contracts\EntityFilter;
use Core\User\Entities\User;

class UsersFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = User::query();
    }

    public function eagerLoad(array $relations): self
    {
        $this->query->with($relations);

        return $this;
    }

    public function role(?array $role): self
    {
        $this->query->whereJsonContains('roles', $role);

        return $this;
    }

    public function search(?string $keyword): self
    {
        $this->query->orWhere('id', 'like', "%{$keyword}%")
            ->orWhere('mobile', 'like', "%{$keyword}%")
            ->orWhere('email', 'like', "%{$keyword}%")
            ->orWhere('display_name', 'like', "%{$keyword}%")
            ->orWhere('real_name', 'like', "%{$keyword}%")
            ->orWhere('slug', 'like', "%{$keyword}%")
            ->orWhere('city', 'like', "%{$keyword}%");

        return $this;
    }
}
