<?php

namespace App\Modules\Organization\Repositories;

use App\Modules\Organization\Entities\OrganizationResource;
use App\Repositories\BaseRepository;

class OrganizationResourceRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'organization_id' => '=',
		'entity_type' => 'like',
		'entity_id' => '=',
	];

    public function model()
    {
        return OrganizationResource::class;
    }
}
