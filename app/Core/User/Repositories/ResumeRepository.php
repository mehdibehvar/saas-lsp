<?php

namespace App\Core\User\Repositories;

use App\Core\User\Entities\Resume;
use App\Repositories\BaseRepository;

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

    public function findByUserID(int $userId): ?Resume
    {
        return $this
            ->queryWithAppliesAndWithoutFilters()
            ->where('user_id', '=', $userId)
            ->first();
    }
}
