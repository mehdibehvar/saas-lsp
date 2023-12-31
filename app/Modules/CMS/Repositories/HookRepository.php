<?php

namespace App\Modules\CMS\Repositories;

use App\Modules\CMS\Entities\Hook;
use Prettus\Repository\Eloquent\BaseRepository;

class HookRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'slug' => 'like',
		'title_fa' => 'like',
		'title_en' => 'like',
		'description' => 'like',
		'file' => 'like',
		'banner' => 'like',
		'persona_ids' => 'like',
		'status' => 'in',
	];

    public function model()
    {
        return Hook::class;
    }
}
