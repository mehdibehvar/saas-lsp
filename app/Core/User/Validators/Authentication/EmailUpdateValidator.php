<?php

namespace App\Core\User\Validators\Authentication;

use App\Core\General\Contracts\EntityValidator;
use Illuminate\Support\Facades\Auth;

class EmailUpdateValidator extends EntityValidator
{
    public function rules(): array
    {
        $user = Auth::user();

        return [
            'input' => 'required|email|unique:users,email,'.$user->id
        ];
    }

    public function attributes(): array
    {
        return ['input' => 'ایمیل'];
    }
}
