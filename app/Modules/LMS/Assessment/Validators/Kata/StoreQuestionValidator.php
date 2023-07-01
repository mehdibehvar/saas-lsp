<?php

namespace App\Modules\LMS\Assessment\Validators\Kata;

use App\Core\General\Contracts\EntityValidator;

class StoreQuestionValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'question' => 'required|string',
            'correct_answer' => 'required|string',
            'answer_time' => 'required|numeric',
            'has_score' => 'required|numeric',
            'max_score' => 'required|numeric',
        ];
    }
}
