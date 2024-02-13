<?php

namespace App\Core\Attribute\Http\Filters;

use App\Core\Attribute\Entities\Attribute;
use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;

class AttributeFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Attribute::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->where(function (Builder $query) use ($searchKey) {
            $query->where('name_fa', 'LIKE', "%$searchKey%")
                ->orWhere('name_en', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function byEntity(?string $entity): static
    {
        if (!empty($entity))
            $this->query->where('entity', $entity);
        return $this;
    }

    public function byCategoryId(?int $categoryId): static
    {
        if (!empty($categoryId)) {
            $this->query->whereHas('categories', function ($q) use ($categoryId) {
                return $q->where('term_id', $categoryId);
            });
        }
        return $this;
    }

    public function byTemplate(?string $template): static
    {
        if (!empty($template)) {
            $this->query->where('template', $template);
        }
        return $this;
    }


    public function isVerified(): static
    {
        $this->query->where('is_verified', true);
        return $this;
    }
}
