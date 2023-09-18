<?php

namespace App\Modules\HR\Shared\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\HR\Shared\Entities\Employee;
use Illuminate\Database\Eloquent\Builder;


class EmployeeFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Employee::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->orWhere('full_name', 'LIKE', "%$searchKey%");
        });

        return $this;
    }
}
