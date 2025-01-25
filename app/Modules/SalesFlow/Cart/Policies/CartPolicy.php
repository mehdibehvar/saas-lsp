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

namespace App\Modules\SalesFlow\Cart\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\HLMS\Entities\Course as HLMSCourse;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product as LMSProduct;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use Illuminate\Database\Eloquent\Builder;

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

    public function add(User $user, BaseModel $entity): AccessResponse
    {
        $morphs = [(new HLMSCourse())->getMorphClass(), (new LMSProduct())->getMorphClass()];
        if (\in_array($entity->getMorphClass(), $morphs, true) && $this->existsItem($user, $entity)) {
            return AccessResponse::deny('این محصول در سبد شما وجود دارد یا قبلا توسط شما خریداری شده است.');
        }

        if (\in_array($entity->getMorphClass(), $morphs, true) && Enrollment::haveAlreadyEnrolled($entity, $user)) {
            return AccessResponse::deny('شما قبلا در این دوره ثبت نام کرده اید.');
        }

        return AccessResponse::allow();
    }

    public function addHidden(User $user, BaseModel $entity): AccessResponse
    {
        $morphs = [(new HLMSCourse())->getMorphClass(), (new LMSProduct())->getMorphClass()];
        if (\in_array($entity->getMorphClass(), $morphs, true) && $this->existsPaidItem($user, $entity)) {
            return AccessResponse::deny('این محصول قبلا توسط شما خریداری شده است.');
        }

        if (\in_array($entity->getMorphClass(), $morphs, true) && Enrollment::haveAlreadyEnrolled($entity, $user)) {
            return AccessResponse::deny('شما قبلا در این دوره ثبت نام کرده اید.');
        }

        return AccessResponse::allow();
    }

    public function delete(User $user, Cart $cart): AccessResponse
    {
        return AccessResponse::allow();
    }

    private function existsPaidItem(User $user, BaseModel $entity): bool
    {
        return CartItem::query()
            ->whereHas('cart', static function (Builder $query) use ($user): void {
                $query->where('user_id', '=', $user->id)
                    ->whereIn('status', [CartStatus::PAID])
                ;
            })
            ->where('entity_type', '=', $entity->getMorphClass())
            ->where('entity_id', '=', $entity->getKey())
            ->exists()
        ;
    }

    private function existsItem(User $user, BaseModel $entity): bool
    {
        return CartItem::query()
            ->whereHas('cart', static function (Builder $query) use ($user): void {
                $query->where('user_id', '=', $user->id)
                    ->where('type', '=', CartType::CART)
                    ->whereIn('status', [CartStatus::PENDING, CartStatus::DRAFT, CartStatus::PAID])
                ;
            })
            ->where('entity_type', '=', $entity->getMorphClass())
            ->where('entity_id', '=', $entity->getKey())
            ->exists();
    }
}
