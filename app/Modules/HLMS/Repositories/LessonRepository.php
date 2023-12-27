<?php

namespace App\Modules\HLMS\Repositories;

use App\Modules\HLMS\Entities\Lesson;
use Prettus\Repository\Eloquent\BaseRepository;

class LessonRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'created_by' => '=',
		'module_id' => '=',
		'name_fa' => 'like',
		'name_en' => 'like',
		'order' => 'like',
		'is_active' => 'like',
		'is_published' => 'like',
	];

    public function model()
    {
        return Lesson::class;
    }
}
