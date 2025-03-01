<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Checkers;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course as HLMSCourse;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product as LmsProduct;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\CheckApplyCouponDTO;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Contracts\ApplyChecker;
use App\Modules\Shop\Entities\Order;
use App\Modules\Shop\Entities\Product as ShopProduct;
use App\Modules\Shop\Enums\OrderPaymentStatus;
use App\Modules\Survey\Entities\SurveyItem;
use Illuminate\Database\Query\Builder;

class CheckCouponApplicable extends ApplyChecker
{
    private const ACCESS_DENY = 'شما نمی توانید از این کدتخفیف استفاده کنید';

    public function check(CheckApplyCouponDTO $DTO): AccessResponse
    {
        if (!$this->isCouponApplicable($DTO->coupon, $DTO->user)) {
            return AccessResponse::deny(self::ACCESS_DENY);
        }

        return parent::check($DTO);
    }

    private function isCouponApplicable(Coupon $coupon, User $user): bool
    {
        return $coupon->isApplicableUser($user) && $this->mustHaveEntities($coupon, $user);
    }

    private function mustHaveEntities(Coupon $coupon, User $user): bool
    {
        if ($coupon->must_have_entities->isEmpty()) {
            return true;
        }

        foreach ($coupon->must_have_entities->entities() as $entityType => $ids) {
            if (!$ids) {
                continue;
            }

            $haveEntities = match ($entityType) {
                (new LmsProduct())->getMorphClass()  => $this->existsActiveEnrollment($user, $entityType, (array) $ids),
                (new HLMSCourse())->getMorphClass()  => $this->existsActiveEnrollment($user, $entityType, (array) $ids),
                (new ShopProduct())->getMorphClass() => $this->existsOrderPaid($user, $entityType, (array) $ids),
                (new SurveyItem())->getMorphClass()  => $this->existsCartPaid($user, $entityType, (array) $ids),
            };

            if (!$haveEntities) {
                return false;
            }
        }

        return true;
    }

    private function existsActiveEnrollment(User $user, string $entityType, array $ids): bool
    {
        return Enrollment::query()
            ->where('user_id', '=', $user->id)
            ->where('entity_type', $entityType)
            ->whereIn('entity_id', $ids)
            ->where('is_active', '=', true)
            ->exists()
        ;
    }

    private function existsOrderPaid(User $user, string $entityType, array $ids): bool
    {
        return Order::query()
            ->where('user_id', '=', $user->id)
            ->where('payment_status', '=', OrderPaymentStatus::Succeeded)
            ->whereHas('cart', static function (Builder $query) use ($entityType, $ids): void {
                $query
                    ->where('status', '=', CartStatus::PAID)
                    ->whereHas('items', static function (Builder $query) use ($entityType, $ids): void {
                        $query->where('entity_type', $entityType)
                            ->whereIn('entity_id', $ids)
                        ;
                    })
                ;
            })
            ->exists()
        ;
    }

    private function existsCartPaid(User $user, string $entityType, array $ids): bool
    {
        return Cart::query()
            ->where('user_id', '=', $user->id)
            ->where('status', '=', CartStatus::PAID)
            ->whereHas('items', static function (Builder $query) use ($entityType, $ids): void {
                $query->where('entity_type', $entityType)
                    ->whereIn('entity_id', $ids)
                ;
            })
            ->exists();
    }
}
