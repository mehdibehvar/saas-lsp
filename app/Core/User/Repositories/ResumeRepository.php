<?php

namespace App\Core\User\Repositories;

use App\Core\User\Entities\Resume;
use Prettus\Repository\Eloquent\BaseRepository;

class ResumeRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'type' => 'in',
	];

    public function model()
    {
        return Resume::class;
    }
}
