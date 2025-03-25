<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Types\Filter;
use App\Core\BI\Services\Types\SelectFilter;
use App\Core\BI\Services\Types\Structure;
use App\Modules\LMS\Product\Entities\Product;

class TeacherFilterWidget extends BaseWidget
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('filter', 'filter');
    }

    public function filter(): Filter
    {
        $options = Product::query()
            ->whereHas('teacherFaculty',
                fn ($query) => $query->where('user_id', $this->user->id)
            )
            ->get(['id', 'title'])
            ->toArray();

        return (new Filter())
            ->makeSelect(
                new SelectFilter(
                    name: 'course',
                    options: $options,
                    valueKey: 'id',
                    textKey: 'title'
                )
            )
            ->makeInputSearch('search');
    }
}