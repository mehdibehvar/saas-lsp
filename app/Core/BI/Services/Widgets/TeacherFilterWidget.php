<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Types\Filter;
use App\Core\BI\Services\Types\Structure;
use App\Modules\LMS\Faculty\Enums\FacultyType;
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
            ->whereHas('userFaculty',
                fn ($query) => $query->where('user_id', $this->user->id)
                    ->where('lms_product_faculty.type', FacultyType::Teacher)
            )
            ->get(['id', 'title'])
            ->pluck('title_short', 'id')
            ->toArray();

        return (new Filter())
            ->makeSelect(
                'course',
                $options,
            )
            ->makeInputSearch('search');
    }
}