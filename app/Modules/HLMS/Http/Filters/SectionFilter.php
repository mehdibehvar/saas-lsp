<?php

namespace App\Modules\HLMS\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Lesson;
use App\Modules\HLMS\Entities\Module;
use App\Modules\HLMS\Entities\Section;
use Illuminate\Database\Eloquent\Builder;

class SectionFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Section::query();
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
