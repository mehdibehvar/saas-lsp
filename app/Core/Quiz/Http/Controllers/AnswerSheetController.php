<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Http\Filters\AnswersheetFilter;
use Illuminate\Http\Request;

class AnswerSheetController
{
    public function list(Request $request)
    {
        $answersheets = (new AnswersheetFilter())
            ->quizType($request->quiz_type)
            ->with(['quiz.entity.product', 'user'])
            ->paginate();

            return WebResponse::view(
                'modules.core.quiz.answersheet.list',
                compact('answersheets')
            );
    }
}
