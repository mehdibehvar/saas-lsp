<?php

namespace App\Core\Mentor\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Mentor\Entities\Mentor;
use Illuminate\Database\Eloquent\Builder;
use App\Core\User\Entities\User;

class MentorshipFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Mentor::query();
    }

    public function search(string $searchKey = null): self
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $users = User::query()
                ->where('id', 'LIKE', "%$searchKey%")
                ->where('display_name', 'LIKE', "%$searchKey%")
                ->orWhere('user_email', 'LIKE', "%$searchKey%")
                ->pluck('ID')
                ->toArray();

            $query->whereIn('user_id', $users);
        });

        return $this;
    }
}
