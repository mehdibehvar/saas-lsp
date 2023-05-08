<?php

namespace App\Core\Quiz\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Quiz\Enums\DifficultyLevel;
use App\Core\Quiz\Enums\QuestionType;

class QuestionValidator extends EntityValidator
{
    // TODO: trans attr
    public function rules(): array
    {
        return [
            'type' => 'required|in:'.implode(',', array_column(QuestionType::cases(), 'value')),
            'question' => 'required|string',
            'payload' => 'nullable|array',
            'max_point' => 'required|numeric|min:0|max:10',
            'is_active' => 'nullable|in:on',
            'group' => 'nullable|string|max:128',
            'media' => 'nullable|string|max:256',
            'difficulty_level' => 'nullable|in:'.implode(',', array_column(DifficultyLevel::cases(), 'value')),
        ];
    }
}
