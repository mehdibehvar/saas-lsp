<?php

namespace App\Core\User\Validators\API;

use App\Core\General\Contracts\EntityValidator;
use Illuminate\Support\Facades\Auth;

class UpdateUserValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'real_name' => 'required|string',
            'display_name' => 'nullable|string',
            'gender' => 'nullable|in:m,f,n',
            'birth_date' => 'nullable|date',
            'description' => 'nullable|string',
            'username' => 'nullable|unique:users,username,'. Auth::user()->id .'',
        ];
    }
}
