<?php

namespace App\Modules\SalesFlow\Payment\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Payment\Entities\Payment as PaymentModel;
use App\Modules\SalesFlow\Payment\Http\Resources\PaymentResource;
use App\Modules\SalesFlow\Payment\Services\PaymentService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaymentController
{
    public function requestLink(Cart $cart, Request $request, PaymentService $paymentService): \Illuminate\Http\JsonResponse
    {
        $payment = $paymentService->init($cart, $request->ip(), $request->redirect_url, $request->gateway);

        $link = route('payment.redirect', ['payment' => $payment->id, 'hash' => $paymentService->makeHash($payment)]);
        $payment_id = $payment->id;

        return JsonResponse::success('لینک پرداخت ارسال شد.', compact('link','payment_id'));
    }

    public function check(PaymentModel $payment, Request $request): \Illuminate\Http\JsonResponse
    {
        $status = $request->page === 'success' ? 1 : 0;

        if (
            $payment->cart->user_id !== UserService::userId() ||
            $payment->status->value !== $status ||
            Carbon::parse($payment->updated_at)->addMinutes(config('payment.check_payment_accessible_in_minute'))->isPast()
        ) {
            return JsonResponse::forbidden('زمان مجاز برای دسترسی به این صفحه تمام شده است.');
        }

        return JsonResponse::success('اطلاعات با موفقیت ارسال شد.', (new PaymentResource($payment))->toArray($request));
    }
}
