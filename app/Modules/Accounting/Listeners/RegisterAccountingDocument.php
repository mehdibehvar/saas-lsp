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

namespace App\Modules\Accounting\Listeners;

use App\Core\User\Entities\User;
use App\Modules\Accounting\Entities\AccountingAccount;
use App\Modules\HLMS\Entities\Course as HLMSCourse;
use App\Modules\LMS\Product\Entities\Product as LMSProduct;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\Shop\Entities\Product as ShopProduct;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RegisterAccountingDocument implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public function handle($event): void
    {
        /** @var Cart $cart */
        $cart = $event->cart;
        $user = $event->user;

        if (CartStatus::PAID !== $cart->status) {
            return;
        }

        // check accounts exists.
        if (AccountingAccount::query()->count() <= 0) {
            return;
        }

        self::registerDocuments(
            $cart->items()
                ->with([
                    'cart',
                    'entity',
                    'cart.payments',
                    'cart.payments.gateway',
                ])
                ->get(),
            $event->payment,
            $user
        );
    }

    public static function registerDocuments(Collection $items, Payment $payment, User $user): void
    {
        DB::beginTransaction();

        try {
            /** @var CartItem $item */
            foreach ($items as $item) {
                match (\get_class($item->entity)) {
                    LMSProduct::class  => DocumentRegistrarForLmsEnroll::dispatch($item, $payment, $user),
                    HLMSCourse::class  => RegisterAccountingDocumentForHlmsEnrollment::dispatch($item, $payment, $user),
                    ShopProduct::class => RegisterAccountingDocumentForShop::dispatch($item, $payment, $user),
                };
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));
        }

        DB::commit();
    }
}
