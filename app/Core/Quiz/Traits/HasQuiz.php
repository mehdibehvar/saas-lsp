<?php

namespace App\Core\Quiz\Traits;

use App\Core\Quiz\Entities\Quiz;

/**
 * @property-read \Illuminate\Database\Eloquent\Collection $quizzes
 *
 */
trait HasQuiz
{
    public function quizzes()
    {
        return $this->morphMany(Quiz::class, 'entity', 'entity_type', 'entity_id');
    }
}
