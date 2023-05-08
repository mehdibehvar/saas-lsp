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
            'max_point', 'group', 'answer_description',
            'type', 'question', 'payload',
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
        $question->group = $data['group'] ?? null;
        $question->media = $data['media'] ?? null;
        $question->difficulty_level = $data['difficulty_level'] ?? null;
        $question->answer_description = $data['answer_description'] ?? null;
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

    public function delete(Question $question)
    {
        $question->delete();

        return JsonResponse::success('سوال با موفقیت حذف شد.');
    }
}
