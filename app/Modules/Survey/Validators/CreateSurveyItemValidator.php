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
        $type = $this->requestData['type'];
        $validation = [
            'title' => 'required|min:2',
            'description' => 'nullable|string',
            'video' => 'nullable|url',
            'type' => ['required', Rule::in($validSurveysTypes)],
            'validation_rules' => ['required', 'array'],
            'payload' => 'nullable|array',
        ];
        if ($type == SurveyItemType::ShortText ||
            $type == SurveyItemType::LongText ||
            $type == SurveyItemType::Email ||
            $type == SurveyItemType::Number ||
            $type == SurveyItemType::Url
        ) {
            return $validation;
        } else if ($type == SurveyItemType::MultipleChoice ||
            $type == SurveyItemType::DropdownList
        ) {
            $custom = [
                'options' => ['required', 'array'],
                'options.*.title' => 'nullable|string',
                'options.*.candidate_values' => ['nullable', 'array'],
                'options.*.is_correct' => 'nullable|boolean',
                'options.*.image' => 'nullable|url',
            ];
            return array_merge($validation, $custom);
        }
        return $validation;
    }
}
