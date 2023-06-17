<?php

namespace App\Core\Quiz\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Quiz\Entities\Quiz;
use Illuminate\Database\Eloquent\Builder;

class QuizFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Quiz::query();
    }

    public function search(?string $searchKey): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where('id', '=', $searchKey);
        });

        return $this;
    }

    public function type(?string $type): static
    {
        $this->query->when($type, function (Builder $query) use ($type) {
            $query->where('type', '=', $type);
        });

        return $this;
    }

    public function difficultyLevel(?string $difficultyLevel): static
    {
        $this->query->when($difficultyLevel, function (Builder $query) use ($difficultyLevel) {
            $query->where('difficulty_level', '=', $difficultyLevel);
        });

        return $this;
    }
}
