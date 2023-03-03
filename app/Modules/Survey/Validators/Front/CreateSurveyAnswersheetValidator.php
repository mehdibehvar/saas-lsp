<?php

namespace App\Modules\Survey\Validators\Front;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\Survey\Enums\SurveyItemType;
use Illuminate\Validation\Rule;

class CreateSurveyAnswersheetValidator extends EntityValidator
{
    public function rules(): array
    {
        $validSurveysTypes = collect(SurveyItemType::cases())->pluck('value')->toArray();
        return [
            'id' => 'required|exists:survey_items,id',
            'title' => 'required|string',
            'type' => ['required', Rule::in($validSurveysTypes)],
            'score' => 'required|integer',
            'value' => 'required',
        ];
    }
}
