<?php

namespace App\Modules\LMS\Assessment\Repositories;

use App\Modules\LMS\Assessment\Entities\Assessment;
use Prettus\Repository\Eloquent\BaseRepository;

class AssessmentRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'subscription_id' => '=',
		'product_id' => '=',
		'type' => 'like',
		'step' => 'like',
	];

    public function model()
    {
        return Assessment::class;
    }
}
