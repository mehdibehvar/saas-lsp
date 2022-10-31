<?php

namespace Services\User;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Modules\User\Entities\User;
use Modules\User\Enums\AuthenticationMethods;
use Services\User\AuthService\AuthDTO;
use Services\User\AuthService\Login;
use Services\User\AuthService\OTPBase\Handlers\OTPCodeGenerator;
use Services\User\AuthService\Registration;

class UserService
{
    private User $userEntity;
    private Login $login;
    private Registration $registration;
    private Hash $hash;
    private AuthDTO $authDTO;
    private OTPCodeGenerator $otpCodeGenerator;
    private AuthenticationMethods $authenticationMethod;

    public function __construct(AuthenticationMethods $authenticationMethod)
    {
        $this->authenticationMethod = $authenticationMethod;
        $this->login = new Login();
        $this->registration = new Registration();
        $this->hash = new Hash();
        $this->userEntity = new User();
        $this->otpCodeGenerator = new OTPCodeGenerator();
    }

    public function login(AuthDTO $authDTO = null): User
    {
        return $this->login->handle($authDTO ?? $this->authDTO);
    }

    public function register(AuthDTO $authDTO = null): User
    {
        return $this->registration->handle($authDTO ?? $this->authDTO);
    }

    public function extractRegisterDataFromRequest(Request $request): self
    {
        $this->authDTO = $this->registration->extractRegisterDataFromRequest($request);

        return $this;
    }

    public function can(string $permission, User $user = null): bool
    {
        return true;
    }

    public function deleteActivationKey(int $userId)
    {
        return User::find($userId)->update(
            'activation_key', ''
        );
    }

    public function user(string $guard = null)
    {
        return Auth::user($guard);
    }

    public function getAuthDTO(): AuthDTO
    {
        return $this->authDTO;
    }
}
