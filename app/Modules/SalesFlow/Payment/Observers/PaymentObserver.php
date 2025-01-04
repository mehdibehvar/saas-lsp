<?php

namespace App\Modules\SalesFlow\Payment\Observers;

use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Cart\Services\CartService;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;

class PaymentObserver
{
    public function __construct(private CartService $cartService)
    {
    }

    public function updated(Payment $payment)
    {
        if (
            $payment->isDirty('status') &&
            $payment->getOriginal('status') !== PaymentStatus::PAID &&
            $payment->status === PaymentStatus::PAID &&
            in_array($payment->cart->type, [CartType::CART, CartType::PROFORMA])
        ) {
            $this->cartService->cancelCartsWithSameItems(
                $payment->cart,
                [CartType::CART, CartType::PROFORMA],
                [CartStatus::DRAFT, CartStatus::PENDING]
            );
        }
    }
}