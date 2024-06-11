<?php
namespace App\Core\User\Services\Auth\Types;

class AuthPriority
{
    public ?string $help;

    public function __construct(public string $authType, public AuthField $field)
    {
    }
}
