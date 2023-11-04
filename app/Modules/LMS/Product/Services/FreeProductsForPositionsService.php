<?php

namespace App\Modules\LMS\Product\Services;

use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Database\Eloquent\Builder;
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
            ->where('is_on_sale', 1)
            ->whereJsonContains('free_access', $employeeCurrentPositionsName)
            ->where(function (Builder $query) {
                $enrollmentProductsIds = Enrollment::query()
                    ->where('user_id', $this->user->id)
                    ->where('entity_type', 'lms_products')
                    ->pluck('entity_id')
                    ->toArray();

                $query->whereNotIn('id', $enrollmentProductsIds);
            })
            ->get();
    }
}
