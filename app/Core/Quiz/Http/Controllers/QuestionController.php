<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Validators\QuestionValidator;
use Illuminate\Http\Request;

class QuestionController
{
    public function createOrUpdate(Request $request, Question $question)
    {
        $validator = QuestionValidator::validateOrFail($request->all());
        $data = $validator->only([]);


    }

    public function delete(Question $question)
    {
        $question->delete();

        return JsonResponse::success('سوال با موفقیت حذف شد.');
    }
}
