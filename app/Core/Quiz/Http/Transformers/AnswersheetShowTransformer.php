<?php

namespace App\Core\Quiz\Http\Transformers;

use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Http\Resources\BaseResourceTransformer;
use Carbon\Carbon;

class AnswersheetShowTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'id' => $this->id,
            'user' => $this->user,
            'quiz' => $this->quiz,
            'questions' => $this->getQuestions(),
            'status_in_persian' => $this->status->toPersian(),
            'status_class' => $this->status->toClass(),
            'point' => $this->point ?? 0,
            'starts_at' => $this->starts_at,
            'ends_at' => $this->ends_at,
            'note' => $this->note,
        ];
    }

    private function getQuestions()
    {
        $questions = $this->quiz->questions;

        foreach ($questions as $question) {
            $answer = $this->answers->where('question_id', $question->id)->first();
            $question->answer = $answer;
        }

        return $questions;
    }
}
