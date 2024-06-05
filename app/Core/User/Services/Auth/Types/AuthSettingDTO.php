<?php
namespace App\Core\User\Services\Auth\Types;

use Carbon\Carbon;

class AuthSettingDTO
{
    public function __construct(
        public AuthPriorityCollection $loginFields,
        public AuthFieldCollection $registrationFields,
        public array $verificationFields,
        public string $authTitle,
        public OTPSetting $otp,
        public Carbon $expireAt
    ) {
    }
}
