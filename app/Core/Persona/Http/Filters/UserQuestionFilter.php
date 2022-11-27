<?php

namespace Core\Persona\Http\Filters;

use Core\Contracts\EntityFilter;
use Core\Persona\Entities\Persona;
use Core\Persona\Entities\UserQuestion;
use Illuminate\Database\Eloquent\Builder;

class UserQuestionFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = UserQuestion::query();
    }

    public function category($car): static
    {
        $this->query->where('category', '=', $car);

        return $this;
    }

    public function search(string $searchKey = null): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where('question', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
