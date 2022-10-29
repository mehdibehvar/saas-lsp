<?php

namespace Services\User;


use Illuminate\Support\Facades\Hash;
use Modules\User\Entities\User;
use Services\User\Authentication\AuthDTO;
use Services\User\Authentication\Authentication;
use Services\User\Authentication\Login;
use Services\User\Authentication\Registration;
use Services\User\Exceptions\UserExistsException;

class UserService
{
    private Login $login;
    private Registration $registration;
    private Hash $hash;

    public function __construct()
    {
        $this->login = new Login();
        $this->registration = new Registration();
        $this->hash = new Hash();
    }

    public function login(AuthDTO $authDTO): User
    {
        return $this->login->handle($authDTO);
    }

    /**
     * @throws UserExistsException
     */
    public function register(AuthDTO $authDTO): User
    {
        return $this->registration->handle($authDTO);
    }

    public function can(string $permission, User $user = null)
    {

    }

    public function generatePassword(int $length = 8): string
    {
        return $this->hash::make(str_random($length));
    }
}
