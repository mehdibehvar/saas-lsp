<?php

namespace App\Core\Quiz\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Quiz\Enums\DifficultyLevel;
use App\Core\Quiz\Enums\QuestionType;

class QuestionValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'type' => 'required|in:' . implode(',', array_column(QuestionType::cases(), 'value')),
            'question' => 'required|string',
            'payload' => 'nullable|array',
            'payload.max_range' => 'nullable|numeric|min:3|max:10',
            'max_point' => 'required|numeric|min:0|max:10',
            'group' => 'nullable|string|max:128',
            'media' => 'nullable|string|max:256',
            'answer_description' => 'nullable|string',
            'difficulty_level' => 'nullable|in:' . implode(',', array_column(DifficultyLevel::cases(), 'value')),
        ];
    }

    public function attributes(): array
    {
        return [
            'type' => 'نوع',
            'question' => 'سوال',
            'max_point' => 'نمره',
            'group' => 'گروه',
            'difficulty_level' => 'سطح سوال',
        ];
    }
}
