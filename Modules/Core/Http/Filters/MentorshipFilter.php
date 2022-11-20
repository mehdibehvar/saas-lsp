<?php

namespace Modules\Core\Http\Filters;

use Illuminate\Database\Eloquent\Builder;
use Modules\Core\Entities\Mentor;
use Modules\User\Entities\User;
use Services\Contracts\EntityFilter;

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
                ->where('display_name', 'LIKE', "%$searchKey%")
                ->orWhere('user_email', 'LIKE', "%$searchKey%")
                ->pluck('ID')
                ->toArray();

            $query->whereIn('user_id', $users);
        });

        return $this;
    }
}
