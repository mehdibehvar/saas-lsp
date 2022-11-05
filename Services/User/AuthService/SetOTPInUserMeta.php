<?php

namespace Services\User\AuthService;

use Illuminate\Support\Carbon;
use Modules\User\Entities\User;
use Services\Notification\NotificationServiceType;

trait SetOTPInUserMeta
{
    public function setOTPForUser(User $user, OTPCodeGenerator $otpCodeGenerator, Carbon $expiresAt): string
    {
        $otp = $otpCodeGenerator->generate();
        $user->otp = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(2);
        $user->save();

        return $otp;
    }

    public function getUserNotificationChannelFromData(array $data): array
    {
        return isset($data['mobile']) ? ['key' => 'sms', 'value' => $data['mobile']]
            : ['key' => 'email', 'value' => $data['email']];
    }

    public function setOTPForUserAndSendNotification(User $user, array $data, OTPCodeGenerator $otpCodeGenerator): void
    {
        $otp = $this->setOTPForUser($user, $otpCodeGenerator, Carbon::now()->addMinutes(2));
        $channel = $this->getUserNotificationChannelFromData($data);
        $this->notificationService
            ->setNotificationType(NotificationServiceType::from(ucfirst($channel['key']))->value)
            ->send($channel['value'], ['otp' => $otp], $this->notificationQueueName);
    }
}
