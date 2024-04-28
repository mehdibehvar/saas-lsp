<?php

namespace App\Modules\LMS\Enrollment\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class EnrollmentAPSRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'national_code' => 'required|string',
            'product_id' => 'required|integer|in:86,89,91',
            'full_name' => 'required|string',
        ];
    }
}
