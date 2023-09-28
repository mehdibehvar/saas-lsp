<?php

namespace App\Core\Quiz\Traits;

use App\Core\Quiz\Entities\Quiz;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property-read MorphMany $quizzes
 */
trait HasQuiz
{
    public function quizzes(): MorphMany
    {
        return $this->morphMany(Quiz::class, 'entity', 'entity_type', 'entity_id');
    }
}
