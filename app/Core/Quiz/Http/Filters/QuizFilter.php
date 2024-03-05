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
            $query->where('id', $searchKey);
        });

        return $this;
    }

    public function entityType(?string $entityType): static
    {
        $this->query->when($entityType, function (Builder $query) use ($entityType) {
            $query->where('entity_type', $entityType);
        });

        return $this;
    }

    public function type(?string $type): static
    {
        $this->query->when($type, function (Builder $query) use ($type) {
            $query->where('type', $type);
        });

        return $this;
    }

    public function product(?string $product): static
    {
        if (! $product) {
            return $this;
        }

        [$productType, $productId] = explode(',', $product);
        $this->query->whereHasMorph('entity', ['lms_product_items'], function ($query) use ($productId) {
            $query->where('product_id', $productId);
        });

        return $this;
    }

    public function withSum(string $relation, string $column): self
    {
        $this->query->withSum($relation, $column);

        return $this;
    }
}
