<?php

namespace App\Core\Quiz\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Quiz\Entities\Answer;

class AnswerValidator extends EntityValidator
{
    public function rules(): array
    {
        /** @var Answer|null $answer*/
        $answer = request()->route('answer');

        return [
            'corrected_answer' => 'nullable|string',
            'point' => 'required|numeric|min:0|max:'.($answer->question->max_point ?? 10)
        ];
    }

    protected function attributes(): array
    {
        return [
            'corrected_answer' => 'پاسخ صحیح',
            'point' => 'نمره',
        ];
    }
}
