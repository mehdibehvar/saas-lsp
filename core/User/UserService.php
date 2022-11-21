<?php

namespace Core\User;

use Core\User\AuthService\AuthService;
use Core\User\Enums\AuthType;
use Illuminate\Support\Facades\Auth;
use Modules\User\Entities\User;

class UserService
{
    private AuthType $authType = AuthType::OtpBased;

    public function setAuthenticationMethod(AuthType $authType): self
    {
        $this->authType = $authType;

        return $this;
    }

    public function authentication(): AuthService
    {
        return new AuthService($this->authType);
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
