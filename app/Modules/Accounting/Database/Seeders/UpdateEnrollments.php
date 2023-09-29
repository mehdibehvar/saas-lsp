<?php

namespace App\Modules\Accounting\Database\Seeders;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Seeder;

class UpdateEnrollments extends Seeder
{
    public function run()
    {
        /* @var Collection|Cart[] $carts */
        $carts = Cart::query()
            ->where('status', '=', CartStatus::PAID)
            ->get();
        $enrollments = Enrollment::query()
            ->whereIn('user_id', $carts->pluck('user_id')->toArray())
            ->get();

        /* @var Enrollment $enrollment */
        foreach ($enrollments as $enrollment) {
            /* @var ?CartItem $item */
            $item = CartItem::query()
                ->with(['cart', 'cart.coupon', 'coupon'])
                ->whereHas('cart', function (Builder $query) use ($enrollment) {
                    $query->where('user_id', '=', $enrollment->user_id);
                })
                ->where('entity_type', '=', $enrollment->entity_type)
                ->where('entity_id', '=', $enrollment->entity_id)
                ->first();
            if (!$item) {
                continue;
            }
            $enrollment->timestamps = false;
            $enrollment->cart_id = $item->cart_id;
            $enrollment->pay_amount = $item->amountPaidForThisItem();
            $enrollment->save();
        }

    }
}
