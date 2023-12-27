<?php

namespace App\Modules\LMS\Assessment\Repositories;

use App\Modules\LMS\Assessment\Entities\AssessmentStep;
use Prettus\Repository\Eloquent\BaseRepository;

class AssessmentStepRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'assessment_id' => '=',
		'passed' => 'like',
		'tries' => 'like',
	];

    public function model()
    {
        return AssessmentStep::class;
    }
}
