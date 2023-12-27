<?php

namespace App\Core\Quiz\Repositories;

use App\Core\Quiz\Entities\AnswerLog;
use Prettus\Repository\Eloquent\BaseRepository;

class AnswerLogRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'answer_id' => '=',
		'answer' => 'like',
		'status' => 'in',
	];

    public function model()
    {
        return AnswerLog::class;
    }
}
