<?php

namespace App\Core\Access\Repositories;

use App\Core\Access\Entities\Permission;
use Prettus\Repository\Eloquent\BaseRepository;

class PermissionRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'name_en' => 'like',
		'name_fa' => 'like',
	];

    public function model()
    {
        return Permission::class;
    }
}
