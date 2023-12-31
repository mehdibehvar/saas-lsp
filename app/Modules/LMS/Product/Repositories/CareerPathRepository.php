<?php

namespace App\Modules\LMS\Product\Repositories;

use App\Modules\LMS\Product\Entities\CareerPath;
use Prettus\Repository\Eloquent\BaseRepository;

class CareerPathRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'slug' => 'like',
		'name_fa' => 'like',
		'name_en' => 'like',
		'days_to_complete' => 'like',
		'created_by' => '=',
	];

    public function model()
    {
        return CareerPath::class;
    }
}
