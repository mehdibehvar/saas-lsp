<?php

namespace App\Modules\Organization\Traits;

use App\Modules\Organization\Entities\Organization;

trait HasOrganizations
{
    public function organizations()
    {
        return $this->morphToMany(Organization::class, 'entity');
    }
}
