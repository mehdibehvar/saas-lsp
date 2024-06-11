<?php

namespace App\Core\Quiz\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Quiz;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class UserParticipateQuizForm extends Component
{
    public function __construct(protected Quiz $quiz)
    {
    }

    public function render()
    {
        $quiz = $this->quiz;
        $isUserParticipated = $quiz->isUserParticipated(Auth::user()->id);
        $questions = $quiz->questions()
            ->with(['attachments', 'answers', 'answers.user'])
            ->orderBy('created_at')
            ->get();

        return WebResponse::view(
            'modules.core.quiz.components.user-participate-form',
            compact('questions', 'quiz', 'isUserParticipated')
        );
    }
}
