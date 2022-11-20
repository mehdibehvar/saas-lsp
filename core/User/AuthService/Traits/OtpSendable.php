<?php

namespace Core\User\AuthService;


use Illuminate\Support\Carbon;
use Modules\User\Entities\User;
use Services\Notification\NotificationService;
use Services\Notification\NotificationServiceType;

trait OtpSendable
{
    public function sendOtp(User $user, int|string $otp): void
    {
        $notificationService = new NotificationService();
        $via = null;

        if (!is_null($user->email)) {
            $via = $user->email;
            $notificationService->setNotificationType(NotificationServiceType::Email->value);
        } else {
            $via = $user->mobile;
            $notificationService->setNotificationType(NotificationServiceType::Sms->value);
        }

        $notificationService->send($via, ['otp' => $otp]);
    }

    public function verifyOtp()
    {

    }

    public function setOtpForUser(User $user): int|string
    {
        $otp = OtpGenerator::generateNumber();
        $user->otp = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(2);
        $user->save();

        return $otp;
    }
}
