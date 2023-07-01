<?php

namespace App\Modules\LMS\Faculty\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\User\Entities\User;
use App\Modules\LMS\Faculty\Entities\Faculty;
use App\Modules\LMS\Faculty\Enums\Type;
use Illuminate\Database\Eloquent\Builder;

class MentorFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Faculty::query();
        $this->query->with('user');
        $this->query->whereIn('type', [Type::Mentor, Type::Assistant]);
    }

    public function search(?string $keyword = null): self
    {
        if (is_null($keyword) or empty($keyword)) {
            return $this;
        }

        $this->query->when($keyword, function (Builder $query) use ($keyword) {
            $users = User::query()
                ->orWhere('real_name', 'LIKE', "%$keyword%")
                ->orWhere('display_name', 'LIKE', "%$keyword%")
                ->orWhere('mobile', 'LIKE', "%$keyword%")
                ->orWhere('email', 'LIKE', "%$keyword%")
                ->orWhere('slug', 'LIKE', "%$keyword%")
                ->pluck('id')
                ->toArray();

            $query->whereIn('user_id', $users);
        });

        return $this;
    }
}
