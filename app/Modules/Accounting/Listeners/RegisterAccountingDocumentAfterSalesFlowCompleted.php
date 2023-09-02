<?php

namespace App\Modules\Accounting\Listeners;

use App\Modules\Accounting\Entities\AccountingAccount;
use App\Modules\LMS\Product\Entities\Product as LMSProduct;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\Shop\Entities\Product as ShopProduct;

class RegisterAccountingDocumentAfterSalesFlowCompleted
{
    public function handle($event)
    {
        $cart = $event->cart;
        $user = $event->user;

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
