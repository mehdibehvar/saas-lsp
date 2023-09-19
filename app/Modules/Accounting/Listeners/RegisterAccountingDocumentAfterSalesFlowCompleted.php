<?php

namespace App\Modules\Accounting\Listeners;

use App\Modules\Accounting\Entities\AccountingAccount;
use App\Modules\LMS\Product\Entities\Product as LMSProduct;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;
use App\Modules\Shop\Entities\Product as ShopProduct;

class RegisterAccountingDocumentAfterSalesFlowCompleted
{
    /**
     * @throws CartException
     */
    public function handle($event)
    {
        /* @var Cart $cart */
        $cart = $event->cart;
        $user = $event->user;

        if (CartStatus::PAID != $cart->status) {
            CartException::cartNotPaid();
        }

        // check accounts exists.
        if (AccountingAccount::query()->count() <= 0) {
            return;
        }

        /* @var CartItem $item */
        foreach ($cart->items()->with(['cart', 'entity', 'cart.payments', 'cart.payments.gateway'])->get() as $item) {
            $entity = $item->entity;

            if (get_class($entity) == LMSProduct::class) {
                RegisterAccountingDocumentForLmsEnrollment::dispatch($item, $user);
            }

            if (get_class($entity) == HLMSCourse::class) {
                RegisterAccountingDocumentForHlmsEnrollment::dispatch($item, $user);
            }

            if (get_class($entity) == ShopProduct::class) {
                RegisterAccountingDocumentForShop::dispatch($item, $user);
            }
        }
    }
}
