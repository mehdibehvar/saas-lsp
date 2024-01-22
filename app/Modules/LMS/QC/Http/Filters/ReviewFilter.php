<?php

namespace App\Modules\LMS\QC\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\LMS\QC\Entities\Review;

class ReviewFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Review::query();
    }

    public function search(string $keyword = null): self
    {
        if ($keyword) {
            $this->query->where('comment', 'like', "%$keyword%");
        }

        return $this;
    }
}
