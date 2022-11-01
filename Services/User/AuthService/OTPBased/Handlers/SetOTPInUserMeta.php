<?php

namespace Services\User\AuthService\OTPBased\Handlers;

use Carbon\Carbon;
use Modules\User\Entities\User;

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
}
