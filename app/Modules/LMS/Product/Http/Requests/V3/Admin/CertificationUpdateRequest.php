<?php

namespace App\Modules\LMS\Product\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;
use App\Modules\LMS\Product\Enums\CertificationLevel;
use App\Modules\LMS\Product\Enums\CertificationType;
use Illuminate\Validation\Rules\Enum;

class CertificationUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'type' => ['required', new Enum(CertificationType::class)],
            'level' => ['required', new Enum(CertificationLevel::class)],
            'duration_hours' => ['nullable', 'integer'],
        ];
    }

    public function attributes()
    {
        return [
            'action' => 'اقدام',
        ];
    }
}
