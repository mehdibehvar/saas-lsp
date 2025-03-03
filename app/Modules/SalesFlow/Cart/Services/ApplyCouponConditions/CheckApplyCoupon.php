<?php

declare(strict_types=1);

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

namespace App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Exceptions\Business\CouponException;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Checkers\CheckCampaignCoupon;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Checkers\CheckCartBelongsToUser;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Checkers\CheckCouponApplicable;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Checkers\CheckCouponAvailable;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Checkers\CheckCouponEntitiesApplicable;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Checkers\CheckCouponExist;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Checkers\CheckCouponNotExpired;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Checkers\CheckCouponUserLimit;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Checkers\CheckMinCartPrice;
use phpDocumentor\Reflection\Types\This;

class CheckApplyCoupon
{
    public static function checkByCart(
        User $user,
        Coupon $coupon,
        Cart $cart
    ): AccessResponse {
        $DTO = (new CheckApplyCouponDTO(
            $coupon->label,
            $cart->total_price,
            $cart->items->pluck('entity')->all(),
            $user,
            $cart->user_id
        ));
        $DTO->coupon = $coupon;

        $firstCondition = new CheckCartBelongsToUser();
        $firstCondition
            ->setNext(new CheckCouponNotExpired())
            ->setNext(new CheckCouponAvailable())
            ->setNext(new CheckCouponUserLimit())
            ->setNext(new CheckMinCartPrice())
            ->setNext(new CheckCouponApplicable())
            ->setNext(new CheckCouponEntitiesApplicable())
            ->setNext(new CheckCampaignCoupon());

        return $firstCondition->check($DTO);
    }

    public static function checkCoupon(string $label, int $totalPrice, array $entities, ?User $user): Coupon
    {
        if (!$user) {
            return self::checkWithoutUser($label, $totalPrice, $entities);
        }

        return self::checkWithUser($label, $totalPrice, $entities, $user);
    }

    public static function checkWithUser(string $label, int $totalPrice, array $entities, User $user): Coupon
    {
        $DTO = (new CheckApplyCouponDTO($label, $totalPrice, $entities, $user));

        $firstCondition = new CheckCouponExist();
        $firstCondition
            ->setNext(new CheckCouponNotExpired())
            ->setNext(new CheckCouponAvailable())
            ->setNext(new CheckCouponUserLimit())
            ->setNext(new CheckMinCartPrice())
            ->setNext(new CheckCouponApplicable())
            ->setNext(new CheckCouponEntitiesApplicable())
            ->setNext(new CheckCampaignCoupon());

        $response = $firstCondition->check($DTO);

        if ($response->denied()) {
            throw new CouponException($response->message());
        }

        return $DTO->coupon;
    }

    public static function checkWithoutUser(string $label, int $totalPrice, array $entities): Coupon
    {
        $DTO = (new CheckApplyCouponDTO($label, $totalPrice, $entities));

        $firstCondition = new CheckCouponExist();
        $firstCondition
            ->setNext(new CheckCouponNotExpired())
            ->setNext(new CheckCouponAvailable())
            ->setNext(new CheckMinCartPrice())
            ->setNext(new CheckCouponEntitiesApplicable())
            ->setNext(new CheckCampaignCoupon());

        $response = $firstCondition->check($DTO);

        if ($response->denied()) {
            throw new CouponException($response->message());
        }

        return $DTO->coupon;
    }
}
