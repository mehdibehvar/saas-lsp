<?php

namespace App\Modules\SalesFlow\Cart\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Course as HLMSCourse;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product as LMSProduct;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

// TODO: develop CartPolicy.
class CartPolicy
{
    public function viewAny(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function view(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function add(User $user, Model $entity): AccessResponse
    {
        if (in_array($entity->getMorphClass(), ['hlms_courses', 'lms_products']) && CartItem::query()
            ->whereHas('cart', function (Builder $query) use ($user) {
                $query->where('user_id', '=', $user->id)
                    ->whereIn('status', [
                        CartStatus::PENDING->value, CartStatus::DRAFT->value,
                        CartStatus::FAILED->value, CartStatus::PAID->value
                    ]);
            })
            ->where('entity_type', '=', $entity->getMorphClass())
            ->where('entity_id', '=', $entity->getKey())
            ->exists()) {
            return AccessResponse::deny('این محصول در سبد شما وجود دارد یا قبلا توسط شما خریداری شده است.');
        }

        if (in_array($entity->getMorphClass(), ['hlms_courses', 'lms_products']) && Enrollment::haveAlreadyEnrolled($entity, $user)) {
            return AccessResponse::deny('شما قبلا در این دوره ثبت نام کرده اید.');
        }

        return AccessResponse::allow();
    }

    public function delete(User $user, Cart $cart): AccessResponse
    {
        return AccessResponse::allow();
    }
}
