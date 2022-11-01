<?php

namespace Services\User\AuthService;

use Illuminate\Support\Carbon;
use Modules\User\Entities\User;
use Services\User\AuthService\OTPBased\Handlers\OTPCodeGenerator;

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
}
