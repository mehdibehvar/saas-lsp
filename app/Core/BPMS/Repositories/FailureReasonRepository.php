<?php

namespace App\Core\BPMS\Repositories;

use App\Core\BPMS\Entities\FailureReason;
use Prettus\Repository\Eloquent\BaseRepository;

class FailureReasonRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'workflow_id' => '=',
		'reason' => 'like',
	];

    public function model()
    {
        return FailureReason::class;
    }
}
