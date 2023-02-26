<?php

namespace App\Core\Access\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Access\Entities\Role;

class RolesFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Role::query();
    }

    public function search(?string $keyword): self
    {
        $this->query
            ->orWhere('name_en', 'like', "%{$keyword}%")
            ->orWhere('name_fa', 'like', "%{$keyword}%")
            ->orWhereJsonContains('permissions', "%{$keyword}%");

        return $this;
    }
}
