<?php

namespace App\Modules\Messenger\Report\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class ReportRequest extends FormRequest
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
