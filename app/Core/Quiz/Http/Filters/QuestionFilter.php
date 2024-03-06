<?php

namespace App\Core\Quiz\Http\Filters;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Contracts\EntityFilter;
use App\Core\Quiz\Entities\Question;
use App\Core\User\Entities\User;

class QuestionFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Question::query();
    }

    public function accessMine(User $user): static
    {
        if (has_min_access(RoleLevel::Editor, 'quiz', $user)) {
            return $this;
        }
        $this->query->whereHas('quiz', fn ($query) => $query
            ->whereHasMorph('entity', ['lms_product_items'], fn ($query) => $query
                ->whereHas('product', fn ($query) => $query
                    ->whereHas('userFaculty', fn ($query) => $query
                        ->where('users.id', $user->id)
                    )
                )
            )
        );

        return $this;
    }
}
