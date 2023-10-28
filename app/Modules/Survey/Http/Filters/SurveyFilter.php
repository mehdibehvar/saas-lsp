<?php

namespace App\Modules\Survey\Http\Filters;

use App\Modules\Survey\Entities\Survey;
use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;

class SurveyFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Survey::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->where(function (Builder $query) use ($searchKey) {
            $query->where('title', 'LIKE', "%$searchKey%")
                ->orWhere('slug', 'LIKE', "%$searchKey%")
                ->orWhere('content', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
