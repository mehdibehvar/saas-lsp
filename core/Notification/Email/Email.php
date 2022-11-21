<?php

namespace Core\Notification\Email;

use Core\Notification\Notification;

class Email implements Notification
{
    public function send(string|array $via, array $data = [], string $queue = null)
    {
        // TODO: Implement send() method.
    }
}
