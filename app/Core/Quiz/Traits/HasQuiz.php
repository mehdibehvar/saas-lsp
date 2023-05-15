<?php

namespace App\Core\Quiz\Traits;

use App\Core\Quiz\Entities\Quiz;

trait HasQuiz
{
    public function quizzes()
    {
        return $this->morphMany(Quiz::class, 'entity', 'entity_type', 'entity_id');
    }
}
