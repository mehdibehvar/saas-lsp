<?php

namespace App\Modules\Survey\Validators\Admin;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\Survey\Enums\SurveyItemType;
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
            'ord' => 'nullable|integer',
            'validation_rules' => ['required', 'array'],
            'payload' => 'required|array',
            'payload.cta_btn_text' => 'required|string|max:50',
            'unique_id' => 'string|size:32'
        ];
        if ($type == SurveyItemType::ShortText->value ||
            $type == SurveyItemType::LongText->value ||
            $type == SurveyItemType::Email->value ||
            $type == SurveyItemType::Number->value ||
            $type == SurveyItemType::File->value ||
            $type == SurveyItemType::Url->value
        ) {
            return $validation;
        } else if ($type == SurveyItemType::MultipleChoice->value ||
            $type == SurveyItemType::DropdownList->value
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
