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
            'answers.*.id' => 'required|exists:survey_items,id',
            'answers.*.title' => 'required|string',
            'answers.*.type' => ['required', Rule::in($validSurveysTypes)],
            'answers.*.score'=> 'required|numeric',
            'answers.*.options' => 'nullable|array',
            'answers.*.value' => 'required',
        ];
    }
}
