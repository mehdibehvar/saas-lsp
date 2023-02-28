<?php

namespace App\Modules\Organization\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\Organization\Entities\Organization;
use App\Modules\Organization\Entities\OrganizationResource;
use Illuminate\Database\Eloquent\Builder;

class ResourcesFilter extends EntityFilter
{
    public function __construct(Organization $organization)
    {
        $this->query = OrganizationResource::query()
            ->with('entity')
            ->where('organization_id', '=', $organization->getKey());
    }

    public function search(string $searchKey = null): static
    {
        // TODO: complete search method for ResourcesFilter.
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey);
        });

        return $this;
    }

    public function type(string $type = null): static
    {
        $entityType = config("modelMap.$type");
        $this->query->when($type, function (Builder $query) use ($entityType) {
            $query->where('entity_type', '=', $entityType);
        });

        return $this;
    }
}
