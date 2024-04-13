<?php

namespace App\Core\Quiz\Events;

use App\Core\Quiz\Entities\Answersheet;

class AnswersheetUpdated
{
    public function __construct(public Answersheet $answersheet)
    {
    }
}
