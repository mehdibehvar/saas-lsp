<?php

namespace App\Modules\HLMS\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Lesson;
use Illuminate\Database\Eloquent\Builder;

class LessonFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Lesson::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where('id', '=', $searchKey)
                ->orWhere('name_en', 'LIKE', "%$searchKey%")
                ->orWhere('name_fa', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
