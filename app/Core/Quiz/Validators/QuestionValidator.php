<?php

namespace App\Core\Quiz\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Quiz\Enums\DifficultyLevel;
use App\Core\Quiz\Enums\QuestionType;

class QuestionValidator extends EntityValidator
{
    public function rules(): array
    {
        $array = [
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

        if (QuestionType::tryFrom($this->get('type'))->isFile()) {
            $array['payload.allowed_file_formats'] = 'required|array';
            $array['payload.max_file_size'] = 'required|integer';
            $array['payload.min_file_size'] = 'required|integer';
        }
        if (QuestionType::tryFrom($this->get('type'))->isDescriptive()) {
            $array['payload.min_words'] = 'required|integer';
            $array['payload.max_words'] = 'required|integer';
        }


        return $array;
    }

    public function attributes(): array
    {
        return [
            'type' => 'نوع',
            'question' => 'سوال',
            'max_point' => 'نمره',
            'group' => 'گروه',
            'difficulty_level' => 'سطح سوال',
            'payload.allowed_file_formats' => 'فرمت‌های قابل قبول',
            'payload.max_file_size' => 'حداکثر اندازه فایل',
            'payload.min_file_size' => 'حداقل اندازه فایل',
            'payload.max_words' => 'حداکثر تعداد کلمات',
            'payload.min_words' => 'حداقل تعداد کلمات',
        ];
    }

    protected function messages(): array
    {
        return [
            'payload.allowed_file_formats' => 'نوع فایل‌های مجاز را از لیست موجود باید انتخاب کنید. امکان وارد کردن نوع، به صورت دستی نیست.'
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
