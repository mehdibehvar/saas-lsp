<?php

namespace App\Core\User\Repositories;

use App\Core\User\Entities\UserLastActivityLog;
use App\Repositories\BaseRepository;

class UserLastActivityLogRepository extends BaseRepository
{
    public function model()
    {
        return UserLastActivityLog::class;
    }
}
