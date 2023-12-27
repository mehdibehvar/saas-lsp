<?php

namespace App\Modules\Survey\Repositories;

use App\Modules\Survey\Entities\Candidate;
use Prettus\Repository\Eloquent\BaseRepository;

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
