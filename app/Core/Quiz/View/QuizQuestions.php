<?php

namespace App\Core\Quiz\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Quiz;
use Illuminate\View\Component;

class QuizQuestions extends Component
{
    public function __construct(protected ?Quiz $quiz)
    {
    }

    public function render()
    {
        $questions = $this->quiz?->questions->sortByDesc('created_at');
        if (!$questions) {
            return;
        }

        return WebResponse::view(
            'modules.core.quiz.components.questions',
            compact('questions')
        );
    }
}
