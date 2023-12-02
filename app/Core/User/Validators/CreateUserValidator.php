<?php

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;

class CreateUserValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'real_name' => 'required',
            'mobile' => 'required|mobile|unique:users,mobile',
            'email' => 'nullable|email|unique:users,email',
            'got_acceptance_to_create_user' => 'nullable|in:on',
            'mobile_verified' => 'nullable|in:on',
            'send_login_info' => 'nullable|in:on',
            'password' => 'nullable|min:8',
            'position_id' => 'required|exists:hr_positions,id',
            'other_positions' => 'nullable|array',
            'other_positions.*' => 'exists:hr_positions,id',
            'got_acceptance_to_create_user' => 'required|in:on',
        ];
    }

    public function messages(): array
    {
        return [
            'got_acceptance_to_create_user.required' => 'لطفا تیک "با ایشان برای ساخت اکانت کاربری هماهنگ کردم" بزنید'
        ];
    }
}
