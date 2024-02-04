<?php

namespace App\Modules\LMS\Faculty\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\User\Entities\User;
use App\Modules\LMS\Faculty\Enums\FacultyType;

class FacultyFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = User::query();
    }

    public function as(FacultyType $type)
    {
        $this->query->whereHas('productFaculty',
            fn ($query) => $query->where('lms_product_faculty.type', $type)
                ->where('is_on_sale', true)
        )->with([
            'productFaculty' => fn ($query) => $query
                ->select(['title'])
                ->wherePivot('type', $type)
                ->where('is_on_sale', true),
            'resume' => fn ($query) => $query->select(['user_id', 'type', 'level', 'score'])
        ]);

        return $this;
    }

    public function search(?string $keyword): self
    {
        if (is_null($keyword) or empty($keyword)) {
            return $this;
        }

        $this->query->where(
            fn ($query) => $query->where('users.id', 'like', "%{$keyword}%")
                ->orWhere('users.mobile', 'like', "%{$keyword}%")
                ->orWhere('users.email', 'like', "%{$keyword}%")
                ->orWhere('users.display_name', 'like', "%{$keyword}%")
                ->orWhere('users.real_name', 'like', "%{$keyword}%")
                ->orWhere('users.slug', 'like', "%{$keyword}%")
                ->orWhere('users.city', 'like', "%{$keyword}%")
        );

        return $this;
    }
}
