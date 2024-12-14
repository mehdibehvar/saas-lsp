<?php

namespace App\Core\Platform\Validators;

use App\Core\General\Contracts\EntityValidator;

class ThemeValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'name_fa' => 'required|string|max:512',
            'name_en' => ['required', 'string', 'max:256', 'regex:/^[a-zA-Z0-9\s\']+$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'name_en.regex' => 'در فیلد نام انگلیسی فقط حروف انگلیسی و اعداد مجاز است.',
        ];
    }
}
