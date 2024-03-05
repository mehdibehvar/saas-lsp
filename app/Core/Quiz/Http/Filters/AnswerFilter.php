<?php

namespace App\Core\Quiz\Http\Filters;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Contracts\EntityFilter;
use App\Core\Quiz\Entities\Answer;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;

class AnswerFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Answer::query();
    }

    public function quizType(?string $type): static
    {
        $this->query->when($type, function (Builder $query) use ($type) {
            $query->whereHas('quiz', fn ($query) => $query->where('type', $type));
        });

        return $this;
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
