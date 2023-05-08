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

    public function toggleStatus(Question $question)
    {
        $question->is_active = ! $question->is_active;
        $question->save();

        return JsonResponse::success('سوال مورد نظر '.($question->is_active ? 'فعال' : 'غیرفعال').' شد.');
    }

    public function delete(Question $question)
    {
        $question->delete();

        return JsonResponse::success('سوال با موفقیت حذف شد.');
    }
}
