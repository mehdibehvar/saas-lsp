<?php

namespace Services\User\AuthService;

use Illuminate\Http\Request;
use Services\Notification\NotificationService;

interface Authentication
{
    public function login(Request $request, NotificationService $notificationService): Method;

    public function register(Request $request, NotificationService $notificationService): Method;

    public function logout(): Method;
}
