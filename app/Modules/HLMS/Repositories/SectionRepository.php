<?php

namespace App\Modules\HLMS\Repositories;

use App\Modules\HLMS\Entities\Section;
use Prettus\Repository\Eloquent\BaseRepository;

class SectionRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'created_by' => '=',
		'lesson_id' => '=',
		'name_fa' => 'like',
		'name_en' => 'like',
		'order' => 'like',
		'is_active' => 'like',
	];

    public function model()
    {
        return Section::class;
    }
}
