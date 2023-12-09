<?php

namespace App\Modules\LMS\Faculty\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\LMS\Faculty\Entities\Faculty;
use App\Modules\LMS\Faculty\Enums\Type;

class TeachersFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Faculty::query();
        $this->query->join('users', 'lms_faculty.user_id', '=', 'users.id');
        $this->query->whereIn('lms_faculty.type', [Type::Teacher]);
    }

    public function search(?string $keyword): self
    {
        if (is_null($keyword) or empty($keyword)) {
            return $this;
        }

        $this->query
            ->where('users.id', 'like', "%{$keyword}%")
            ->orWhere('users.mobile', 'like', "%{$keyword}%")
            ->orWhere('users.email', 'like', "%{$keyword}%")
            ->orWhere('users.display_name', 'like', "%{$keyword}%")
            ->orWhere('users.real_name', 'like', "%{$keyword}%")
            ->orWhere('users.slug', 'like', "%{$keyword}%")
            ->orWhere('users.city', 'like', "%{$keyword}%");

        return $this;
    }
}
