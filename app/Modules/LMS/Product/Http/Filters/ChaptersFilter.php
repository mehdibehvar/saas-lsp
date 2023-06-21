<?php

namespace App\Modules\LMS\Product\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;

class ChaptersFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = ProductItem::query();
    }

    public function search(?string $keyword): self
    {
        if (is_null($keyword)) {
            return $this;
        }

        $this->query
            ->where('type', ProductItemType::Chapter)
            ->where('title', 'like', "%$keyword%")
            ->whereNull('root_item')
            ->get(['id', 'title', 'title as text']);

        return $this;
    }
}
