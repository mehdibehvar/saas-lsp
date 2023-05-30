<?php

namespace App\Core\Quiz\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Quiz;
use App\Core\User\Facades\UserService;
use Illuminate\View\Component;

class QuizQuestions extends Component
{
    public function __construct(protected Quiz $quiz)
    {
    }

    public function render()
    {
        $quiz = $this->quiz;
        $questions = $quiz->questions()
            ->with([
                'attachments',
                'answers' => function($query) {
                    $query->where('user_id', '=', UserService::userId());
                }
            ])
            ->orderByDesc('created_at')->get();

        return WebResponse::view(
            'modules.core.quiz.components.questions',
            compact('questions', 'quiz')
        );
    }
}
