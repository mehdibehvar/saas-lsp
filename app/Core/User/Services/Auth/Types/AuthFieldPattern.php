<?php
namespace App\Core\User\Services\Auth\Types;

class AuthFieldPattern
{
    public function __construct(public string $pattern, public string $message)
    {
    }
}
