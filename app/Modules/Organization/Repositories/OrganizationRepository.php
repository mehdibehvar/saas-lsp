<?php

namespace App\Modules\Organization\Repositories;

use App\Modules\Organization\Entities\Organization;
use Prettus\Repository\Eloquent\BaseRepository;

class OrganizationRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'owner_id' => '=',
		'max_discount_percent' => 'like',
		'slug' => 'like',
		'size' => 'in',
		'type' => 'in',
		'name_fa' => 'like',
		'name_en' => 'like',
		'description' => 'like',
	];

    public function model()
    {
        return Organization::class;
    }
}
