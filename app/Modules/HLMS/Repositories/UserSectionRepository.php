<?php

namespace App\Modules\HLMS\Repositories;

use App\Modules\HLMS\Entities\UserSection;
use Prettus\Repository\Eloquent\BaseRepository;

class UserSectionRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'section_id' => '=',
		'course_id' => '=',
	];

    public function model()
    {
        return UserSection::class;
    }
}
