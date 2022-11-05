<?php

namespace Services\User\AuthService\SocialBased;

use Illuminate\Http\Request;
use Services\Notification\Notification;
use Services\User\AuthService\Authentication;
use Services\User\AuthService\Method;
use Services\User\AuthService\SocialBased\Handlers\Login;
use Services\User\AuthService\SocialBased\Handlers\Logout;
use Services\User\AuthService\SocialBased\Handlers\Registration;

class SocialBasedAuthentication implements Authentication
{
    public function login(Request $request, Notification $notificationService): Method
    {
        return new Login($request, $notificationService);
    }

    public function register(Request $request, Notification $notificationService): Method
    {
        return new Registration($request, $notificationService);
    }

    public function logout(): Method
    {
        return new Logout();
    }
}
