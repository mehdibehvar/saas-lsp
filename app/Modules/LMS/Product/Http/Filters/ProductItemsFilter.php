<?php

namespace App\Modules\LMS\Product\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;

class ProductItemsFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = ProductItem::query();
    }


    public function search(?string $keyword): self
    {
        if (!$keyword) {
            return $this;
        }

        $this->query->where('lms_product_items.title', $keyword);

        return $this;
    }

    public function searchWithoutRelation(?string $keyword): self
    {
        if (!$keyword) {
            return $this;
        }

        $this->query->where('title', 'like', "%$keyword%");

        return $this;
    }

    public function chapters(bool $chapters = false): self
    {
        if (!$chapters) {
            return $this;
        }

        $this->query->where('lms_product_items.type', ProductItemType::Chapter);

        return $this;
    }

    public function superType(?string $supertype = null): self
    {
        if (is_null($supertype) or empty($supertype)) {
            return $this;
        }

        $this->query->join('lms_products', 'lms_product_items.product_id', '=', 'lms_products.id')
            ->where('lms_products.supertype', $supertype);

        return $this;
    }

    public function type(?int $type = null): self
    {
        if (!$type) {
            return $this;
        }
        $this->query->where('type', ProductItemType::tryFrom($type));
        return $this;
    }
}
