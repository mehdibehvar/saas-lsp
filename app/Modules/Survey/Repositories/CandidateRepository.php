<?php

namespace App\Modules\Survey\Repositories;

use App\Modules\Survey\Entities\Candidate;
use App\Repositories\BaseRepository;

class CandidateRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'title' => 'like',
		'content' => 'like',
	];

    public function model()
    {
        return Candidate::class;
    }
}
