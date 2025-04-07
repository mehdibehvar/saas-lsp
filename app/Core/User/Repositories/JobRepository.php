<?php

namespace App\Core\User\Repositories;

use App\Core\User\Entities\Job;
use App\Repositories\BaseRepository;

class JobRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id' => '=',
        'title' => 'like',
    ];

    public function model(): string
    {
        return Job::class;
    }
}
