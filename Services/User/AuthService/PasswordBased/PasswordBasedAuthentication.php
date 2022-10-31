<?php

namespace Services\User\AuthService\PasswordBased;

use Illuminate\Http\Request;
use Services\Notification\NotificationService;
use Services\User\AuthService\Authentication;
use Services\User\AuthService\Method;
use Services\User\AuthService\PasswordBased\Handlers\Login;
use Services\User\AuthService\PasswordBased\Handlers\Registration;

class PasswordBasedAuthentication implements Authentication
{
    public function login(Request $request): Method
    {
        return new Login($request);
    }

    public function register(Request $request, NotificationService $notificationService): Method
    {
        return new Registration($request, $notificationService);
    }
}
