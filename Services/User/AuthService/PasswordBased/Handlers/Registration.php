<?php

namespace Services\User\AuthService\PasswordBased\Handlers;

use Illuminate\Http\Request;
use Services\Notification\NotificationService;
use Services\User\AuthService\Method;

class Registration implements Method
{
    public function __construct(private Request $request, private NotificationService $notificationService)
    {
    }

    public function handle()
    {

    }
}
