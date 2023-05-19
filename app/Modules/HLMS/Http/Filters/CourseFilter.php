<?php

namespace App\Modules\HLMS\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\HLMS\Entities\Course;
use Illuminate\Database\Eloquent\Builder;

class CourseFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Course::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where('id', '=', $searchKey)
                ->orWhere('slug', 'LIKE', "%$searchKey%")
                ->orWhere('name_en', 'LIKE', "%$searchKey%")
                ->orWhere('name_fa', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function status($status): static
    {
        $this->query->when($status, function (Builder $query) use ($status) {
            $query->where('status', '=', $status);
        });

        return $this;
    }
}
