<?php

namespace Services\User\Authentication;

class AuthDTO
{
    public string $mobile;
    public string $email;
    public string $fullName;

    public function getMobile(): string
    {
        return $this->mobile;
    }

    public function getFullName(): string
    {
        return $this->fullName;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
}
