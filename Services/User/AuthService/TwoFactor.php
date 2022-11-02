<?php

namespace Services\User\AuthService;

use Illuminate\Http\Request;
use Services\Notification\Notification;

interface TwoFactor
{
    public function verifyOtp(Request $request): Method;

    public function sendOtp(Request $request, Notification $notificationService): Method;
}
