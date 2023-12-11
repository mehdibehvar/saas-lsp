<?php

namespace App\Core\Notify\Repositories;

use App\Repositories\BaseRepository;
use App\Core\Notify\Entities\UserTelegram;

class UserTelegramRepository extends BaseRepository
{

    public function model(): string
    {
        return UserTelegram::class;
    }
}
