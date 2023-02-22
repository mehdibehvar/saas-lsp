<?php

namespace App\Modules\LMS\Faculty\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\User\Entities\User;
use App\Modules\LMS\Faculty\Entities\Faculty;
use App\Modules\LMS\Faculty\Enums\Type;

class TeachersFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Faculty::query();
        $this->query->with('user');
        $this->query->whereIn('type', [Type::Teacher]);
    }

    public function search(?string $keyword): self
    {
        if (is_null($keyword) or empty($keyword)) {
            return $this;
        }

        $this->query->orWhere('id', 'like', "%{$keyword}%")
            ->orWhere('mobile', 'like', "%{$keyword}%")
            ->orWhere('email', 'like', "%{$keyword}%")
            ->orWhere('display_name', 'like', "%{$keyword}%")
            ->orWhere('real_name', 'like', "%{$keyword}%")
            ->orWhere('slug', 'like', "%{$keyword}%")
            ->orWhere('city', 'like', "%{$keyword}%");

        return $this;
    }
}
