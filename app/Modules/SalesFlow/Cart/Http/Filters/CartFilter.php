<?php

namespace App\Modules\SalesFlow\Cart\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Database\Eloquent\Builder;

class CartFilter extends EntityFilter
{
    public function __construct(Builder $query)
    {
        $this->query = $query;
    }

    public function search($searchKey): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->orWhereHas('user', function (Builder $query) use ($searchKey) {
                    $query->where('mobile', 'like', "%$searchKey%")
                        ->orWhere('email', 'like', "%$searchKey%")
                        ->orWhere('display_name', 'like', "%$searchKey%")
                        ->orWhere('real_name', 'like', "%$searchKey%")
                        ->orWhere('slug', 'like', "%$searchKey%");
                });
        });

        return $this;
    }

    public function user($userId)
    {
        $this->query->when($userId, function (Builder $query) use ($userId) {
            $query->where('user_id', '=', $userId);
        });

        return $this;
    }

    public function status($status): static
    {
        $this->query->when($status, function (Builder $query) use ($status) {
            $query->where('status', '=', $status);
        });

        return $this;
    }

    public function type(array $types): static
    {
        $this->query->when(!empty($types), function (Builder $query) use ($types) {
            $query->whereIn('type', $types);
        });

        return $this;
    }

    public function with(array|string $relations = null): self
    {
        $with = [];

        foreach ($relations as $relation) {
            if (str($relation)->startsWith('lmsProductItems.entity')) {
                $with['lmsProductItems']['entity'] = fn ($query) => $query->select('id', 'slug', 'title', 'price', 'meta')
                    ->withCount([
                        'items' => function ($query) {
                            $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                                ->whereNotNull('published_at');
                        }
                    ]);
            } else {
                $with[] = $relation;
            }
        }

        $this->query->with($with);

        return $this;
    }

    public function whereIn(string $column, array $conditions): self
    {
        $this->query->whereIn($column, $conditions);
        return $this;
    }
}
