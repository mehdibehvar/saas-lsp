<?php

namespace App\Modules\LMS\Enrollment\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class EnrollmentIndexRequest extends BaseRequest
{
    private array $types = [
        'lms' => 'lms_products',
        'hlms' => 'hlms_course',
    ];

    public function rules()
    {
        return [
            'type' => ['required', 'in:'.implode(',', array_keys($this->types))]
        ];
    }

    protected function passedValidation()
    {
        $this->merge(['type' => $this->types[$this->type]]);
    }
}
