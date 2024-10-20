<?php

namespace App\Core\User\Validators\Authentication;

use App\Core\General\Contracts\EntityValidator;
use Illuminate\Support\Facades\Auth;

class MobileUpdateValidator extends EntityValidator
{
    public function rules(): array
    {
        $user = Auth::user();

        return [
            'mobile' => ['required', 'mobile', 'unique:users,mobile,' . $user->id]
        ];
    }

    public function attributes(): array
    {
        return ['input' => 'شماره موبایل'];
    }
}
