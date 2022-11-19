<?php

namespace Services\Notification;

interface Notification
{
    public function send(string|array $via, array $data = [], string $queue = null);
}
