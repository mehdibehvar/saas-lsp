<?php

namespace App\Modules\HLMS\Repositories;

use App\Modules\HLMS\Entities\Course;
use Prettus\Repository\Eloquent\BaseRepository;

class CourseRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'created_by' => '=',
		'slug' => 'like',
		'name_en' => 'like',
		'name_fa' => 'like',
		'price' => '=',
		'status' => 'in',
		'is_sequential' => 'like',
	];

    public function model()
    {
        return Course::class;
    }
}
