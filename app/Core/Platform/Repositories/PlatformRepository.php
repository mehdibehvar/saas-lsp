<?php

namespace App\Core\Platform\Repositories;

use App\Core\Platform\Entities\Platform;
use Prettus\Repository\Eloquent\BaseRepository;

class PlatformRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'type' => 'in',
		'slug' => 'like',
		'name_en' => 'like',
		'name_fa' => 'like',
		'namespace' => 'like',
		'is_active' => 'like',
		'is_expanded' => 'like',
		'created_at' => 'like',
		'updated_at' => 'like',
	];

    public function model()
    {
        return Platform::class;
    }
}
