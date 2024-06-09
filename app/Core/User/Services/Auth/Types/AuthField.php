<?php
namespace App\Core\User\Services\Auth\Types;

class AuthField
{
    public string $name;
    public array $validation;
    public AuthFieldConfig $configs;

    public function __construct(string $name, array $validation, AuthFieldConfig $configs)
    {
        $this->name       = $name;
        $this->validation = $validation;
        $this->configs    = $configs;
    }
}
