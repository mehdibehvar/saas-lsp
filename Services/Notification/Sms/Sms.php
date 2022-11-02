<?php

namespace Services\Notification\Sms;

use Services\Notification\Notification;

class Sms implements Notification
{
    public function send(string|array $via, array $data = [], string $queue = null)
    {
        // TODO: Implement send() method.
    }
}
