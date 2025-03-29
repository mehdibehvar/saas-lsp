<?php

namespace App\Core\Platform\Repositories;

use App\Core\Platform\Entities\ClientSetting;
use App\Repositories\BaseRepository;

class ClientSettingRepository extends BaseRepository
{
    public function model(): string
    {
        return ClientSetting::class;
    }
}