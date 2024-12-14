<?php

namespace App\Core\User\DTOs;

class UserDTO
{
    public ?string $username = null;
    public ?string $national_code = null;
    public ?string $display_name = null;
    public ?string $real_name = null;
    public bool $isEmailVerified = false;
    public ?string $email = null;

    public function __construct(
        public readonly string $mobile,
        public readonly bool $isMobileVerified = false,
    ) {
    }
}
