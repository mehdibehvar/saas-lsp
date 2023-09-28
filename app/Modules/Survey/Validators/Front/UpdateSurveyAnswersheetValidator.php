<?php

namespace App\Modules\Survey\Validators\Front;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\Survey\Enums\SurveyItemType;
use Illuminate\Validation\Rule;

class UpdateSurveyAnswersheetValidator extends EntityValidator
{
    public function rules(): array
    {
        $validSurveysTypes = collect(SurveyItemType::cases())->pluck('value')->toArray();
        return [
            'answersheet_id' => 'required|exists:survey_answersheets,id',
            'answers.*.id' => 'required|exists:survey_items,id',
            'answers.*.title' => 'required|string',
            'answers.*.type' => ['required', Rule::in($validSurveysTypes)],
            'answers.*.score' => 'required|numeric',
            'answers.*.options' => 'nullable|array',
            'answers.*.value' => 'nullable',
            'current_page'=> 'required|integer',
        ];
    }
}
