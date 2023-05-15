<?php

namespace App\Core\Quiz\Traits;

use App\Core\Quiz\Entities\Quiz;

trait HasQuiz
{
    public function quiz()
    {
        return $this->morphMany(Quiz::class, 'entity', 'entity_type', 'entity_id');
    }
}
