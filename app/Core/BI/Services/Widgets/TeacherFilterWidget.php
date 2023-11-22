<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Types\Filter;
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
            ->whereJsonContains('teachers', ['id' => (string) $this->user->id])
            ->orWhereJsonContains('teachers', ['id' => $this->user->id])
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