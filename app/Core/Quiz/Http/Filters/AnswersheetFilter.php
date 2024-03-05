<?php

namespace App\Core\Quiz\Http\Filters;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Contracts\EntityFilter;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;

class AnswersheetFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Answersheet::query();
    }

    public function quizId(?int $quizId): static
    {
        $this->query->when($quizId, function (Builder $query) use ($quizId) {
            $query->where('quiz_id', $quizId);
        });

        return $this;
    }

    public function userId(?int $userId): static
    {
        $this->query->when($userId, function (Builder $query) use ($userId) {
            $query->where('user_id', $userId);
        });

        return $this;
    }

    public function product(?string $product): static
    {
        if (! $product) {
            return $this;
        }

        [$productType, $productId] = explode(',', $product);
        $this->query->whereHas('quiz', fn ($query) => $query
            ->whereHasMorph('entity', ['lms_product_items'], function ($query) use ($productId) {
                $query->where('product_id', $productId);
            }));

        return $this;
    }

    public function entity(?string $entityType, ?int $entityId): static
    {
        if (! $entityType) {
            return $this;
        }

        $this->query->whereHas('quiz', fn ($query) => $query
            ->where('entity_type', $entityType)
            ->where('entity_id', $entityId)
        );

        return $this;
    }

    public function orderByFieldValue(string $column, array $values, string $sort = 'DESC'): static
    {
        $values = implode(',', array_map(fn ($item) => "'{$item->value}'", $values));

        $this->query->orderByRaw("FIELD($column , $values) $sort");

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
