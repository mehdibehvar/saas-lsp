<?php

namespace App\Modules\Portfolio\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\Portfolio\Entities\Portfolio;

class PortfolioFilter  extends EntityFilter
{
    public function __construct()
    {
        $this->query = Portfolio::query();
    }

    public function search(?string $keyword = null): self
    {
        $this->query->when($keyword,function ($query) use ($keyword){
            $query->where('name', 'LIKE', "%$keyword%");
        });

        return $this;
    }
}
