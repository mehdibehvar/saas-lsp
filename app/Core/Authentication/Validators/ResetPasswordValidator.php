<?php

namespace App\Core\Authentication\Validators;

use App\Core\General\Contracts\EntityValidator;

class ResetPasswordValidator extends EntityValidator
{
    use HasPasswordDifficulty;

    public function rules(): array
    {
        $passwordRegex = $this->getRegex();

        return [
            'password' => 'required', "regex:/$passwordRegex/", 'confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'password.regex' => $this->passwordFailMessage()
        ];
    }
}
