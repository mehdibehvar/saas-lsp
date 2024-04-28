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
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Entities\Payment as PaymentModel;
use App\Modules\SalesFlow\Payment\Gateways\Snap\Actions\CancelPayment;
use App\Modules\SalesFlow\Payment\Gateways\Snap\Actions\UpdatePayment;
use App\Modules\SalesFlow\Payment\Gateways\Snap\Exceptions\SnapPayException;
use App\Modules\SalesFlow\Payment\Http\Filters\PaymentFilter;
use App\Modules\SalesFlow\Payment\Http\Requests\UpdatePaymentRequest;
use App\Modules\SalesFlow\Payment\Services\PayFlow\PayFlowManager;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PaymentController
{
    public function list(Request $request)
    {
        $payments = (new PaymentFilter())
            ->search($request->get('s'))
            ->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        return WebResponse::view('modules.salesflow.payment.list', compact('payments'));
    }

    public function cancelSnapPay(Payment $payment)
    {
        if ('snappay' !== $payment->gateway->driver) {
            return JsonResponse::badRequest(
                'درگاه پرداخت شما حتما باید اسنپ باشد.'
            );
        }

        try {
            resolve(CancelPayment::class)->sendRequest($payment);
        } catch (Exception|GuzzleException $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));

            return JsonResponse::serviceUnavailable(
                'مشکلی رخ داده است لطفا مجدد تلاش کنید.'
            );
        } catch (SnapPayException $e) {
            return JsonResponse::serviceUnavailable($e->getMessage());
        }

        return JsonResponse::success(
            'پرداخت با موفقیت لغو شد.'
        );

    }

    public function updateSnapPay(Payment $payment, UpdatePaymentRequest $request)
    {
        if ('snappay' !== $payment->gateway->driver) {
            return JsonResponse::badRequest(
                'درگاه پرداخت شما حتما باید اسنپ باشد.'
            );
        }

        try {
            DB::beginTransaction();
            $payment->amount = $request->get('amount');
            $payment->save();
            resolve(UpdatePayment::class)->sendRequest($payment);
            DB::commit();
        } catch (Exception|GuzzleException $e) {
            DB::rollBack();
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));

            return JsonResponse::serviceUnavailable(
                'مشکلی رخ داده است لطفا مجدد تلاش کنید.'
            );
        } catch (SnapPayException $e) {
            return JsonResponse::serviceUnavailable($e->getMessage());
        }

        return JsonResponse::success(
            'پرداخت با موفقیت بروزرسانی شد.'
        );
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
