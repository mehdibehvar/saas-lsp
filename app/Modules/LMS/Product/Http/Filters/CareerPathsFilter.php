<?php

namespace App\Modules\LMS\Product\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\LMS\Product\Entities\CareerPath;

class CareerPathsFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = CareerPath::query();
    }

    public function search(?string $keyword = null): self
    {
        if (is_null($keyword) or empty($keyword)) {
            return $this;
        }

        $this->query
            ->orWhere('slug', 'like', "%$keyword%")
            ->orWhere('name_fa', 'like', "%$keyword%")
            ->orWhere('name_en', 'like', "%$keyword%");

        return $this;
    }
}
