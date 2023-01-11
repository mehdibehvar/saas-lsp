<?php

namespace Modules\LMS\Http\Filters;

use Core\Contracts\EntityFilter;
use Modules\LMS\Entities\Product\ProductItem;
use Modules\LMS\Enums\ProductItemType;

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
            ->get(['id', 'title as name', 'title as text']);

        return $this;
    }
}
