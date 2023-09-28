<?php

namespace App\Modules\CMS\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\CMS\Entities\Post;
use Illuminate\Database\Eloquent\Builder;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;

class PostFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Post::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->orWhere('title', 'LIKE', "%$searchKey%")
                ->orWhere('slug', 'LIKE', "%$searchKey%")
                ->orWhere('note', 'LIKE', "%$searchKey%")
                ->orWhere('content', 'LIKE', "%$searchKey%")
                ->orWhere('meta', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function byType(string|array $type = null): static
    {
        if (!is_null($type) and is_array($type)) {
            $this->query->whereIn('type', $type);
            return $this;
        }
        if (empty($type) || is_null(\App\Modules\CMS\Enums\PostType::tryFrom($type)))
            $this->query->where('type', '!=', PostType::Page->value);
        else
            $this->query->where('type', $type);
        return $this;
    }

    public function byStatus(string $status = null): static
    {
        if (!is_null($status) and !is_null(PostStatus::tryFrom($status)))
            $this->query->where('status', $status);
        if ($status != PostStatus::Trash->value)
            $this->query->where('status', '!=', PostStatus::Trash->value);
        return $this;
    }

    public function byMultipleStatus(array $multipleStatus = null): static
    {
        if (!is_null($multipleStatus))
            $this->query->whereIn('status', $multipleStatus);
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

    public function byCategory(int $category = null): static
    {
        if (!empty($category) and !is_null($category)) {
            $this->query->whereHas('terms', function (Builder $query) use ($category) {
                $query->where('term_id', $category);
            });
        }
        return $this;
    }

    public function between(string $column, string $start = null, string $end = null): static
    {
        if (!empty($start))
            $this->query->where($column, '>=', $start);
        if (!empty($end))
            $this->query->where($column, '<=', $end);
        return $this;
    }

    public function take(int $count): self
    {
        $this->query->take($count);

        return $this;
    }

    public function isFeatured(?bool $isFeatured = false): self
    {
        if (is_null($isFeatured)) {
            return $this;
        }
        $q = $isFeatured == true ? "true" : "false";
        $this->query->whereRaw('json_contains(`meta`, ' . "'$q'" . ', \'$."is_featured"\')');

        return $this;
    }

    public function customOrderBy(?string $orderBy = null)
    {
        match ($orderBy) {
            'asc' => $this->query->orderBy('id', 'asc'),
            'desc' => $this->query->orderBy('id', 'desc'),
            'most_commented' => $this->query->withCount('comments')->orderByDesc('comments_count'),
            null => $this->query->orderByDesc('id'),
        };

        return $this;
    }
}
