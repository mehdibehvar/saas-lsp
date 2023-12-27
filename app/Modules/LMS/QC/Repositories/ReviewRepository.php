<?php

namespace App\Modules\LMS\QC\Repositories;

use App\Modules\LMS\QC\Entities\Review;
use Prettus\Repository\Eloquent\BaseRepository;

class ReviewRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'status' => 'like',
	];

    public function model()
    {
        return Review::class;
    }
}
