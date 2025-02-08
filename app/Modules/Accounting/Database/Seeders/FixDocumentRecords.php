<?php

namespace App\Modules\Accounting\Database\Seeders;

use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Events\SalesFlowCompleted;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use Illuminate\Database\Seeder;

class FixDocumentRecords extends Seeder
{
    public function run()
    {
        AccountingRecord::query()->forceDelete();
        AccountingDocument::query()->forceDelete();

        /** @var Cart[] $carts */
        $carts = Cart::query()
            ->with('user')
            ->where('status', '=', CartStatus::PAID)
            ->get();

        foreach ($carts as $cart) {
            event(
                new SalesFlowCompleted(
                    cart: $cart,
                    payment: $cart->payments->where('status', '=', PaymentStatus::PAID)->first(),
                    user: $cart->user,
                )
            );
        }
    }
}
