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
            'max_point' => 'nullable|numeric|min:0|max:10',
            'group' => 'nullable|string|max:128',
            'media' => 'nullable|string|max:256',
            'answer_description' => 'nullable|string',
            'difficulty_level' => 'nullable|in:' . implode(',', array_column(DifficultyLevel::cases(), 'value')),
            'is_survey' => 'nullable|in:on',
            'do_shared' => 'nullable|in:on',
            'unique_id' => 'string|size:32',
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

    public function hasCustomError(): bool
    {
        if ($this->get('type') != QuestionType::MultiChoice->value) {
            return false;
        }
        $hasError = false;

        if (!$this->get('max_point') && !$this->get('is_survey')) {
            $this->setError('نمره وارد نشده است.');

            $hasError = true;
        }

        $options = $this->get('payload')['options'] ?? null;
        $isOptionTextFilled = false;
        $isCorrectOptionSelected = false;
        foreach ($options as $option) {
            $textFilled = isset($option['text']) && $option['text'];
            $isOptionTextFilled = $isOptionTextFilled || $textFilled;
            if (!$textFilled) {
                continue;
            }
            $isCorrectOptionSelected = $isCorrectOptionSelected || isset($option['is_correct']) && $option['is_correct'] != 0;
        }
        if (!$isOptionTextFilled) {
            $this->setError('گزینه های سوال را وارد کنید.');

            $hasError = true;
        }
        if (!$isCorrectOptionSelected && !$this->get('is_survey')) {
            $this->setError('هیچ گزینه صحیحی را انتخاب نکرده اید!');

            $hasError = true;
        }

        return $hasError;
    }
}
