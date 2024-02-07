<?php

namespace App\Core\Quiz\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Quiz\Entities\Answersheet;
use Illuminate\Database\Eloquent\Builder;

class AnswersheetFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Answersheet::query();
    }

    public function quizType(?string $type): static
    {
        $this->query->when($type, function (Builder $query) use ($type) {
            $query->whereHas('quiz', fn ($query) => $query->where('type', $type));
        });

        return $this;
    }
}
