<?php

namespace App\Modules\SalesFlow\Payment\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Course as HLMSCourse;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product as LMSProduct;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

// TODO: develop PaymentPolicies.
class PaymentPolicies
{
    public function viewAny(User $user): AccessResponse
    {
        // return AccessResponse::deny('message');
        return AccessResponse::allow();
    }

    public function directPay(User $user, Model $entity)
    {
        if (in_array(get_class($entity), [HLMSCourse::class, LMSProduct::class]) && CartItem::query()
                ->whereHas('cart', function (Builder $query) use ($user) {
                    $query->where('user_id', '=', $user->id)
                        ->whereIn('status', [CartStatus::PAID->value]);
                })
                ->where('entity_type', '=', $entity->getMorphClass())
                ->where('entity_id', '=', $entity->getKey())
                ->exists()) {
            return AccessResponse::deny('این محصول قبلا توسط شما خریداری شده است.');
        }

        if (in_array($entity->getMorphClass(), ['hlms_courses', 'lms_product']) && Enrollment::haveAlreadyEnrolled($entity, $user)) {
            return AccessResponse::deny('این محصول قبلا به شما تعلق گرفته است.');
        }

        return AccessResponse::allow();
    }
}
