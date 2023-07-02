<?php

namespace App\Core\Quiz\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Quiz\Entities\Quiz;

class UserParticipateQuizValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'answers' => 'required|array',
        ];
    }

    public function hasCustomError(): bool
    {
        /* @var Quiz $quiz */
        $quiz = request()->route('quiz');
        $questions = $quiz->questions;
        $answers = $this->get('answers');
        foreach ($questions as $question) {
            $userAnswer = $answers[$question->id] ?? null;
            if (!$userAnswer && !$question->is_survey) {
                $this->setError("به سوال \"{$question->question}\" پاسخی نداده اید!");

                return true;
            }
        }

        return false;
    }
}
