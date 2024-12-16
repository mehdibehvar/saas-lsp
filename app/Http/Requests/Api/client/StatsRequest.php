<?php

namespace App\Http\Requests\Api\client;

use App\Http\Requests\BaseRequest;

class StatsRequest extends BaseRequest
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
