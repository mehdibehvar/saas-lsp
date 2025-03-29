<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class XssProtection implements Rule
{
    public function passes($attribute, $value): bool
    {
        $sanitized = html_anti_xss($value);
        return $sanitized === $value;
    }

    public function message(): string
    {
        return ':attribute باید فقط شامل متن ساده باشد. لطفاً کاراکترهای خاص و کدهای HTML را حذف کنید.';
    }
}
