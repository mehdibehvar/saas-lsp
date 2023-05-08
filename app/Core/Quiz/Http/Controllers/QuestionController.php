<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Validators\QuestionValidator;
use Illuminate\Http\Request;

class QuestionController
{
    public function createOrUpdate(Request $request, Quiz $quiz, Question $question)
    {
        $validator = QuestionValidator::validateOrFail($request->all());
        $data = $validator->only([
            'type', 'question', 'payload',
            'max_point', 'is_active', 'group',
            'media', 'difficulty_level',
        ]);

        if (isset($data['payload']['options'])) {
            $data['payload']['options'] = $this->parseOptions($data['payload']['options']);
        }

        $question->quiz_id = $quiz->id;
        $question->type = $data['type'];
        $question->question = $data['question'];
        $question->payload = $data['payload'] ?? null;
        $question->max_point = $data['max_point'];
        $question->is_active = isset($data['is_active']);
        $question->group = $data['group'] ?? null;
        $question->media = $data['media'] ?? null;
        $question->difficulty_level = $data['difficulty_level'] ?? null;
        $question->save();

        return JsonResponse::success('سوال با موفقیت ذخیره شد.');
    }

    // [OptionsShape(['key' => ['text' => "string"], '1' => ['text' => "option text"]])]
    private function parseOptions(array $options): array
    {
        $data = [];

        foreach ($options as $key => $option) {
            $data[$key]['text'] = $option;
        }

        return $data;
    }

    public function toggleStatus(Question $question)
    {
        $question->is_active = !$question->is_active;
        $question->save();

        return JsonResponse::success('سوال مورد نظر ' . ($question->is_active ? 'فعال' : 'غیرفعال') . ' شد.');
    }

    public function delete(Question $question)
    {
        $question->delete();

        return JsonResponse::success('سوال با موفقیت حذف شد.');
    }
}
