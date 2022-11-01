<?php

namespace Services\Notification\Email;

use Services\Notification\Notification;

class Email implements Notification
{
    public function send(string|array $via, array $data = [], string $queue = null)
    {
        // TODO: Implement send() method.
    }
}
