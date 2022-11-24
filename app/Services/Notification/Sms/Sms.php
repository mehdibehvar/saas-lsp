<?php

namespace App\Services\Notification\Sms;

use App\Services\Notification\Notification;
use Illuminate\Database\Eloquent\Collection;
use Modules\User\Entities\User;

class Sms implements Notification
{
    public function send(User|Collection $via, array $data = [], string $queue = null)
    {
        // TODO: Implement send() method.
    }
}
