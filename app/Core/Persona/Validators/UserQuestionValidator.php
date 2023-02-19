<?php

namespace App\Core\Persona\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Persona\Enums\UserQuestionCategory;

class UserQuestionValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'category' => 'required|in:'.UserQuestionCategory::PERSONA->value.','.UserQuestionCategory::MBTI->value,
            'question' => 'required|string|max:4096',
            // [OptionsShape(['int' => "string", '1' => "option text"])]
            'options' => 'required_if:is_descriptive,0|array',
            'options.*' => 'string',
            'point' => 'required|numeric|in:1,2,3,4,5,6,7,8,9,10',
            'is_descriptive' => 'nullable|in:0,1',
            'is_active' => 'nullable|in:on',
        ];
    }
}
