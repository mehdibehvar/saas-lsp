<?php

namespace App\Validators;

use App\Core\General\Contracts\EntityValidator;

class StatsValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            "keys" => ["required", "array", "min:1"],
            "keys.*" => ["string"],
        ];
    }

    public function messages(): array
    {
        return [
            'keys.required' => 'برای دریافت آمار و اطلاعات، ارسال کلیدها الزامی است.',
        ];
    }

}
