<?php

namespace Services\User\AuthService;

use Illuminate\Http\Request;
use Services\Notification\Notification;

interface Authentication
{
    public function login(Request $request, Notification $notificationService): Method;

    public function register(Request $request, Notification $notificationService): Method;

    public function logout(): Method;
}
