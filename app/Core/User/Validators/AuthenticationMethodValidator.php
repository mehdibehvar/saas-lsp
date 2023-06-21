<?php

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\General\Services\Authentication\Enums\AuthType;

class AuthenticationMethodValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'auth_method' => 'required|string',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!AuthType::tryFrom($this->requestData['auth_method'])) {
            $this->setError('نوع احراز هویت نادرست است');

            return true;
        }

        return false;
    }

    public function getAuthMethod(): AuthType
    {
        return AuthType::from($this->requestData['auth_method']);
    }
}
