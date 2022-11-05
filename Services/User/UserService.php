<?php

namespace Services\User;

use Illuminate\Support\Facades\Auth;
use Modules\User\Entities\User;
use Modules\User\Enums\AuthenticationMethods;

class UserService
{
    private AuthenticationMethods $authenticationMethod = AuthenticationMethods::OtpBased;

    public function setAuthenticationMethod(AuthenticationMethods $authenticationMethods): self
    {
        $this->authenticationMethod = $authenticationMethods;

        return $this;
    }

    public function authentication()
    {
        $authService = "Services\\User\\AuthService\\{$this->authenticationMethod->value}\\{$this->authenticationMethod->value}Authentication";
        if (!class_exists($authService)) {
            throw new \InvalidArgumentException('Authentication service does not exist');
        }
        return new $authService;
    }

    public function registerUserWithCustomData(array $data): ?User
    {
        return User::create($data);
    }

    public function can(array|string $permission, User $user = null, string $guard = null): bool
    {
        return can($permission, $user, $guard);
    }

    public function canWithForbiddenPage(array|string $permission, User $user = null, string $guard = null): void
    {
        if (!$this->can($permission, $user, $guard)) {
            abort(403);
        }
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
}
