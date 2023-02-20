<?php

namespace App\Modules\Survey\Validators;

use App\Modules\Survey\Enums\SurveyStatus;
use App\Modules\Survey\Enums\SurveyType;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class UpdateCandidateValidator extends EntityValidator
{
    public function rules(): array
    {

        return [
            'title' => 'required|min:2',
            'content' => 'required',
            'video' => 'nullable|url',
            'entity_type' => 'nullable',
            'entity_id' => 'nullable',
            'custom_voices' => 'nullable|array',
        ];
    }
}
