<?php

namespace App\Core\Comment\Http\Filters;

use App\Core\User\Facades\UserService;
use App\Core\Comment\Entities\Comment;
use App\Core\Comment\Enums\CommentStatus;
use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;

class CommentFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Comment::query();
    }

    public function search(string $searchKey = null): static
    {
        if (!is_null($searchKey))
            $this->query->where(function (Builder $query) use ($searchKey) {
                $query->where('author_email', 'LIKE', "%$searchKey%")
                    ->orWhere('author_name', 'LIKE', "%$searchKey%")
                    ->orWhere('content', 'LIKE', "%$searchKey%")
                    ->orWhere('ip', 'LIKE', "%$searchKey%")
                    ->orWhere('meta', 'LIKE', "%$searchKey%");
            });

        return $this;
    }

    public function byStatus(string $status = null): static
    {
        if (!is_null($status) and !is_null(CommentStatus::tryFrom($status)))
            $this->query->where('status', $status);
        if ($status == 'mine')
            $this->isMine();
        if ($status != CommentStatus::Trash->value)
            $this->query->where('status', '!=', CommentStatus::Trash->value);
        if ($status != CommentStatus::Spam->value)
            $this->query->where('status', '!=', CommentStatus::Spam->value);

        return $this;
    }

    public function byEntityId(string $entityId = null): static
    {
        if (!is_null($entityId))
            $this->query->where('entity_id', $entityId);
        return $this;
    }

    public function byEntityType(string $entityType = null): static
    {
        if (!is_null($entityType)) {
            $entityType = ucfirst($entityType);
            $this->query->where('entity_type', 'LIKE', "%$entityType");
        }
        return $this;
    }

    public function latest(): static
    {
        $this->query->latest();
        return $this;
    }

    public function select(string|array $columns = '*'): static
    {
        $this->query->select($columns);
        return $this;
    }

    public function where(string $column, string $condition, string $target): static
    {
        $this->query->where($column, $condition, $target);
        return $this;
    }

    public function isMine(): static
    {
        $user = UserService::user();
        $this->query->where('author_id', $user->id)->orWhere('author_email', $user->email);
        return $this;
    }
}
