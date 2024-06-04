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

namespace App\Modules\SalesFlow\Payment\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Events\CartItemDeleted;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Entities\Payment as PaymentModel;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Gateways\Snap\Actions\CancelPayment;
use App\Modules\SalesFlow\Payment\Gateways\Snap\Actions\UpdatePayment;
use App\Modules\SalesFlow\Payment\Gateways\Snap\Exceptions\SnapPayException;
use App\Modules\SalesFlow\Payment\Http\Filters\PaymentFilter;
use App\Modules\SalesFlow\Payment\Services\PayFlow\PayFlowManager;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PaymentController
{
    private const TRY_AGAIN = 'مشکلی رخ داده است لطفا مجدد تلاش کنید.';

    private const PAYMENT_CANCELED = 'پرداخت با موفقیت لغو شد.';

    private const PAYMENT_UPDATED = 'پرداخت با موفقیت بروزرسانی شد.';

    public function list(Request $request)
    {
        $payments = (new PaymentFilter())
            ->search($request->get('s'))
            ->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        return WebResponse::view(
            'modules.salesflow.payment.list',
            compact('payments')
        );
    }

    public function cancelSnapPay(Payment $payment)
    {
        try {
            resolve(CancelPayment::class)->sendRequest($payment);
            $payment->status = PaymentStatus::CANCELED;
            $payment->save();
            $payment->cart->status = CartStatus::CANCELED;
            $payment->cart->save();
        } catch (Exception|GuzzleException $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));

            return JsonResponse::serviceUnavailable(self::TRY_AGAIN);
        } catch (SnapPayException $e) {
            return JsonResponse::serviceUnavailable($e->getMessage());
        }

        return JsonResponse::success(self::PAYMENT_CANCELED);
    }

    public function cancelItemSnapPay(Payment $payment, CartItem $cartItem)
    {
        try {
            DB::beginTransaction();
            $cartItem->delete();
            event(new CartItemDeleted($cartItem, $cartItem->cart, UserService::user()));
            resolve(UpdatePayment::class)->sendRequest($payment);
            DB::commit();
        } catch (Exception|GuzzleException $e) {
            DB::rollBack();
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));

            return JsonResponse::serviceUnavailable(self::TRY_AGAIN);
        } catch (SnapPayException $e) {
            return JsonResponse::serviceUnavailable($e->getMessage());
        }

        return JsonResponse::success(self::PAYMENT_UPDATED);
    }

    public function pay(PaymentModel $payment, Request $request): View
    {
        $data = resolve(PayFlowManager::class, compact('payment'))
            ->pay($request->get('hash'))
        ;

        return WebResponse::view('redirect', $data->toArray());
    }

    public function verify(PaymentModel $payment, Request $request): View
    {
        $data = resolve(PayFlowManager::class, compact('payment'))
            ->verify($request->get('hash'), $request->except('hash'))
        ;

        return WebResponse::view('redirect', $data->toArray());
    }
}
