<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Cart\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Enums\PlatformType;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course as HLMSCourse;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product as LmsProduct;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\Shop\Entities\Order;
use App\Modules\Shop\Entities\Product as ShopProduct;
use App\Modules\Shop\Enums\OrderPaymentStatus;
use App\Modules\Survey\Entities\SurveyItem;
use Illuminate\Database\Eloquent\Builder;

class CouponPolicy extends Policy
{
    protected string $module = 'salesflow';

    public function apply(User $user, Coupon $coupon, Cart $cart)
    {
        if ($user->id !== $cart->user_id) {
            return AccessResponse::deny('شما نمی توانید برروی این سبد کدتخفیف اعمال کنید.');
        }

        if (! $coupon->isActive()) {
            return AccessResponse::deny('کدتخفیف شما منقضی شده است.');
        }

        if ($coupon->hasUserUsedMoreThanLimitPerUser($user)) {
            return AccessResponse::deny('شما قبلا از این کدتخفیف استفاده کرده اید.');
        }

        if ($coupon->isCartPriceLessThanMinCartPrice($cart)) {
            return AccessResponse::deny('مبلغ سبد شما کمتر از حد مجاز است.');
        }

        if (! $coupon->isApplicableUser($user) || ! $this->mustHaveEntities($coupon, $user)) {
            return AccessResponse::deny('شما نمی توانید از این کدتخفیف استفاده کنید.');
        }

        if (! $this->applicableEntities($coupon, $cart)) {
            $text = $cart->items->count() > 1 ? 'محصولات' : 'محصول';

            return AccessResponse::deny("این کدتخفیف برای این {$text} قابل استفاده نیست.");
        }

        if ($coupon->ownerEntity !== null && $coupon->ownerEntity instanceof Campaign) {
            $marketingModuleIsActive = (bool) Platform::query()
                ->where('type', '=', PlatformType::Module)
                ->where('slug', '=', 'marketing')
                ->pluck('is_active')
                ->first();
            if (! $marketingModuleIsActive) {
                return AccessResponse::deny('شما نمی توانید از این کدتخفیف استفاده کنید.');
            }

            if (! $coupon->ownerEntity->isActive()) {
                return AccessResponse::deny('شما نمی توانید از این کدتخفیف استفاده کنید.');
            }
        }

        return AccessResponse::allow();
    }

    public function mustHaveEntities(Coupon $coupon, User $user): bool
    {
        if ($coupon->must_have_entities->isEmpty()) {
            return true;
        }

        foreach ($coupon->must_have_entities->entities() as $entityType => $ids) {
            if (! $ids) {
                continue;
            }

            $haveEntities = match ($entityType) {
                (new LmsProduct())->getMorphClass(), (new HLMSCourse())->getMorphClass() => Enrollment::query()
                    ->where('user_id', '=', $user->id)
                    ->where('entity_type', $entityType)
                    ->whereIn('entity_id', $ids)
                    ->where('is_active', '=', true)
                    ->exists(),
                (new ShopProduct())->getMorphClass() => Order::query()
                    ->where('user_id', '=', $user->id)
                    ->where('payment_status', '=', OrderPaymentStatus::Succeeded)
                    ->whereHas('cart', function (Builder $query) use ($entityType, $ids) {
                        $query
                            ->where('status', '=', CartStatus::PAID)
                            ->whereHas('items', function (Builder $query) use ($entityType, $ids) {
                                $query->where('entity_type', $entityType)
                                    ->whereIn('entity_id', $ids);
                            });
                    })->exists(),
                (new SurveyItem())->getMorphClass() => Cart::query()
                    ->where('user_id', '=', $user->id)
                    ->where('status', '=', CartStatus::PAID)
                    ->whereHas('items', function (Builder $query) use ($entityType, $ids) {
                        $query->where('entity_type', $entityType)
                            ->whereIn('entity_id', $ids);
                    })
            };

            if (! $haveEntities) {
                return false;
            }
        }

        return true;
    }

    public function applicableEntities(Coupon $coupon, Cart $cart): bool
    {
        $applicableEntities = $coupon
                ->couponEntities()
                ->where('entity_type', '!=', (new User())->getMorphClass());

        if (! $applicableEntities->exists()) {
            return true;
        }

        $couponEntities = $applicableEntities->get();
        foreach ($couponEntities->groupBy('entity_type') as $entityType => $entities) {
            if (! $cart->items()
                ->where('entity_type',  $entityType)
                ->whereIn('entity_id', $entities->pluck('entity_id')->toArray())
                ->exists()) {
                return false;
            }
        }

        return true;
    }

    public function unapply(User $user, Coupon $coupon, Cart $cart)
    {
        if ($user->id !== $cart->user_id) {
            return AccessResponse::deny('این سبد خرید متعلق به شما نیست.');
        }

        if (! $this->isCouponAppliedOn($coupon, $cart)) {
            return AccessResponse::deny('این کدتخفیف به سبد شما تعلق ندارد.');
        }

        return AccessResponse::allow();
    }

    private function isCouponAppliedOn(Coupon $coupon, Cart $cart)
    {
        if ($cart->coupon_id === $coupon->id) {
            return true;
        }

        return $cart->items()
            ->whereHas(
                'coupon',
                fn (Builder $query) => $query->where('id', '=', $coupon->id)
            )
            ->exists();
    }
}
