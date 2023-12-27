<?php

namespace App\Modules\Messenger\Report\Repositories;

use App\Modules\Messenger\Report\Entities\Report;
use Prettus\Repository\Eloquent\BaseRepository;

class ReportRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => 'like',
		'user_id' => 'like',
		'reportable_type' => 'like',
		'reportable_id' => '=',
	];

    public function model()
    {
        return Report::class;
    }
}
