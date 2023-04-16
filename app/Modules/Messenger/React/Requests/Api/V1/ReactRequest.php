<?php

namespace App\Modules\React\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class ReactRequest extends FormRequest
{
    public function rules()
    {
        return [
            'type' => [
                'required',
                'string',
            ],
        ];
    }
}
