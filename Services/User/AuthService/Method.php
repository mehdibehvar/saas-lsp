<?php

namespace Services\User\AuthService;

use Illuminate\Http\Request;
use Modules\User\Entities\User;

abstract class Method
{
    abstract public function handle();

    abstract protected function validateData(): array;

    protected function findUser(array $data): User|null
    {
        return User::where('mobile', $data['mobile'] ?? '')
            ->orWhere('email', $data['email'] ?? '')->first();
    }
}
