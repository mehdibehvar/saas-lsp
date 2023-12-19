<?php

namespace App\Core\Notify\Repositories;

use App\Repositories\BaseRepository;
use App\Core\Notify\Entities\NotificationTemplate;

class NotificationTemplateRepository extends BaseRepository
{
    public function model(): string
    {
        return NotificationTemplate::class;
    }
}
