<?php

namespace App\Modules\LMS\Product\Services;

use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Database\Eloquent\Collection;

class FreeProductsForPositionsService
{
    public function __construct(private User $user)
    {
    }

    public function products(): ?Collection
    {
        $employee = Employee::findByUserId($this->user->id);
        if (!$employee) {
            return null;
        }

        $employeeCurrentPositionsName = $employee->allPositions()->pluck('name_en')->toArray();

        return Product::query()
            ->whereJsonContains('free_access', $employeeCurrentPositionsName)
            ->get();
    }
}
