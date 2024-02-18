<?php

namespace App\Modules\Portfolio\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\Portfolio\Entities\Portfolio;
use Illuminate\Database\Eloquent\Builder;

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

    public function byCategory(int $category = null): static
    {
        if (!empty($category) and !is_null($category)) {
            $this->query->whereHas('terms', function (Builder $query) use ($category) {
                $query->where('term_id', $category);
            });
        }
        return $this;
    }
}
