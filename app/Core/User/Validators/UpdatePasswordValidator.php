<?php

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Facades\UserService;
use Illuminate\Support\Facades\Hash;

class UpdatePasswordValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
//            'current_password' => 'required',
            'password' => 'required|confirmed|min:6',
        ];
    }


    public function hasCustomError(): bool
    {
//        $currentUser = UserService::user();
//        if (!Hash::check($this->requestData['current_password'], $currentUser->password)) {
//            $this->setError('رمزعبور فعلی نادرست میباشد');
//
//            return true;
//        }

        return false;
    }
}
