<?php

namespace App\Modules\Support\Repositories;

use App\Modules\Support\Entities\Community;
use Prettus\Repository\Eloquent\BaseRepository;

class CommunityRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'slug' => 'like',
		'name_en' => 'like',
		'name_fa' => 'like',
		'is_active' => 'in',
	];

    public function model()
    {
        return Community::class;
    }
}
