<?php

namespace App\Core\User\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\User\Entities\User;

class UsersFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = User::query();
    }

    public function role(?array $role): self
    {
        $this->query->whereJsonContains('roles', $role);

        return $this;
    }

    public function search(?string $keyword = null): self
    {
        if (is_null($keyword) or empty($keyword)) {
            return $this;
        }

        $this->query->orWhere('id', 'like', "%{$keyword}%")
            ->orWhere('mobile', 'like', "%{$keyword}%")
            ->orWhere('email', 'like', "%{$keyword}%")
            ->orWhere('display_name', 'like', "%{$keyword}%")
            ->orWhere('real_name', 'like', "%{$keyword}%")
            ->orWhere('slug', 'like', "%{$keyword}%")
            ->orWhere('city', 'like', "%{$keyword}%");

        return $this;
    }

    public function filter(array $keyValues = []): self
    {
        if (empty($keyValues)) {
            return $this;
        }

        foreach ($keyValues as $column => $value) {
            $this->query->where($column, $value);
        }

        return $this;
    }
}
