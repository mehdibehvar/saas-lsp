<?php

namespace App\Core\User\Services\OTPService\Generators;

use App\Core\User\Contracts\OTPGenerator;

class RealGenerator implements OTPGenerator
{
    public function generate(): string
    {
        $codeLength = config('services.sms.verification_code_length');

        return implode(
            '',
            array_map(
                static fn () => random_int(0, 9),
                range(1, $codeLength)
            )
        );
    }
}
