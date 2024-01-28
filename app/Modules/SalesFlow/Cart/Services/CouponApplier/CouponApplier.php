<?php

namespace App\Modules\SalesFlow\Cart\Services\CouponApplier;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Events\CouponApplied;
use Illuminate\Support\Facades\Gate;

class CouponApplier
{
    public function __construct(
        private Cart            $cart,
        private readonly string $couponLabel,
        private readonly User   $user,
    ) {
    }

    /**
     * @throws CouponApplierException
     */
    public function apply(): Coupon
    {
        /** @var Coupon $coupon */
        $coupon = Coupon::query()
            ->where('label', '=', $this->couponLabel)
            ->first();

        if (!$coupon) {
            throw CouponApplierException::couponDoesNotExist();
        }

        $response = Gate::inspect('apply', [Coupon::class, $coupon, $this->cart]);
        if ($response->denied()) {
            throw CouponApplierException::customMessage($response->message());
        }

        // Remove coupon on current cart and cart items.
        $this->resetCart();

        if (!$coupon->apply_separately_to_all && $coupon->applicable_entities->isEmpty()) {
            $this->cart->coupon_id = $coupon->id;
            $this->cart->save();
        } elseif (!$coupon->applicable_entities->isEmpty()) {
            foreach ($coupon->applicable_entities->entities() as $table => $ids) {
                if (!$ids) {
                    continue;
                }

                $this->cart->items()
                    ->where('entity_type', '=', $table)
                    ->whereIn('entity_id', $ids)
                    ->update(['coupon_id' => $coupon->id]);
            }
        } else {
            $this->cart->items()->update(['coupon_id' => $coupon->id]);
        }

        event(new CouponApplied($coupon, $this->cart, $this->user));

        return $coupon;
    }

    public function resetCart(): bool
    {
        $this->cart->coupon_id = null;
        $this->cart->save();
        $this->cart->items()->update(['coupon_id' => null]);

        return true;
    }
}
