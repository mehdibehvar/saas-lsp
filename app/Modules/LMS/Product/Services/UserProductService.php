<?php

namespace App\Modules\LMS\Product\Services;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Database\Eloquent\Collection;

class UserProductService
{
    public function getEnrollment(Product|ProductItem $entity, User $user): ?Enrollment
    {
        return Enrollment::has('entity')
            ->whereNull('refunded_at')
            ->where('is_active', true)
            ->where('user_id', $user->id)
            ->where(function ($query) use ($entity) {
                $query->where(function ($query) use ($entity) {
                    $query->where('entity_type', (new Product())->getMorphClass())
                        ->where('entity_id', $entity->product_id);
                });

                $query->orWhere(function ($query) use ($entity) {
                    $query->where('entity_type', (new ProductItem())->getMorphClass())
                        ->where('entity_id', $entity->parent_id);
                });

                $query->orWhere(function ($query) use ($entity) {
                    $query->where('entity_type', (new ProductItem())->getMorphClass())
                        ->where('entity_id', $entity->id);
                });
            })
            ->first();
    }

    public function userCourses(User $user): ?Collection
    {
        return Enrollment::query()
            ->has('entity')
            ->where('user_id', $user->id)
            ->where('entity_type', (new Product())->getMorphClass())
            ->whereNull('refunded_at')
            ->where('is_active', true)
            ->get();
    }

    public function userChapters(User $user): ?Collection
    {
        return Enrollment::query()
            ->has('entity')
            ->where('type', EnrollmentType::Chapter)
            ->where('user_id', $user->id)
            ->where('entity_type', (new ProductItem())->getMorphClass())
            ->whereNull('refunded_at')
            ->where('is_active', true)
            ->get();
    }

    public function userLastSeen(User $user): ?Enrollment
    {
        return Enrollment::query()
            ->has('entity')
            ->where('user_id', $user->id)
            ->whereNull('refunded_at')
            ->where('is_active', true)
            ->orderByDesc('last_log_date')
            ->first();
    }

    public function userLastBuy(User $user): ?Enrollment
    {
        return Enrollment::query()
            ->where('user_id', $user->id)
            ->whereNull('refunded_at')
            ->where('is_active', true)
            ->orderByDesc('id')
            ->first();
    }
}
