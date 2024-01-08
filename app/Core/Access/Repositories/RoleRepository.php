<?php

namespace App\Core\Access\Repositories;

use App\Core\Access\Entities\Role;
use App\Repositories\BaseRepository;

class RoleRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'name_en' => 'like',
	];

    public function model()
    {
        return Role::class;
    }
}
