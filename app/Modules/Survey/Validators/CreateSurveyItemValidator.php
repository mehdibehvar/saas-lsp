<?php

namespace App\Modules\Survey\Validators;

use App\Modules\Survey\Enums\SurveyItemType;
use App\Modules\Survey\Enums\SurveyStatus;
use App\Modules\Survey\Enums\SurveyType;
use Core\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class CreateSurveyItemValidator extends EntityValidator
{
    public function rules(): array
    {
        $validSurveysTypes = collect(SurveyItemType::cases())->pluck('value')->toArray();
        return [
            'title' => 'required|min:2',
            'content' => 'nullable|string',
            'video' => 'nullable|url',
            'type' => ['required', Rule::in($validSurveysTypes)],
            'validation_rules' => ['required', 'array']
        ];
    }
}
