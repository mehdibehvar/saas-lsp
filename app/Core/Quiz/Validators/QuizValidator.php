<?php

namespace App\Core\Quiz\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Quiz\Enums\DifficultyLevel;
use App\Core\Quiz\Enums\QuizType;

class QuizValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'type' => 'required|in:'.implode(',', array_column(QuizType::cases(), 'value')),
            'difficulty_level' => 'nullable|in:'.implode(',', array_column(DifficultyLevel::cases(), 'value')),
            'max_point' => 'nullable|numeric|min:0|max:10',
            'max_duration' => 'nullable|numeric',
            'is_active' => 'nullable|in:on',
        ];
    }

    public function attributes(): array
    {
        return [
            'type' => 'نوع',
            'max_duration' => 'فرصت پاسخگویی',
            'max_point' => 'نمره',
            'difficulty_level' => 'سطح سوال',
        ];
    }
}
