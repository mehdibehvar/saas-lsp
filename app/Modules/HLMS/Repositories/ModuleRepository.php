<?php

namespace App\Modules\HLMS\Repositories;

use App\Modules\HLMS\Entities\Module;
use Prettus\Repository\Eloquent\BaseRepository;

class ModuleRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'created_by' => '=',
		'course_id' => '=',
		'name_fa' => 'like',
		'name_en' => 'like',
		'order' => 'like',
		'is_active' => 'like',
	];

    public function model()
    {
        return Module::class;
    }
}
