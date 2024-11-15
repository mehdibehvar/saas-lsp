<?php

namespace App\Core\User\Services\OTPService\Generators;

use App\Core\User\Contracts\OTPGenerator;

class FakeGenerator implements OTPGenerator
{
    const TEST_CODE = '123456';

    public function generate(): string
    {
        return self::TEST_CODE;
    }
}
