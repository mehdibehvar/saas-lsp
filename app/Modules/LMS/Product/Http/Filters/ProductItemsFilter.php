<?php

namespace App\Modules\LMS\Product\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\LMS\Product\Entities\ProductItem;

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

        $this->query->where('title', 'like',"%$keyword%");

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
}
