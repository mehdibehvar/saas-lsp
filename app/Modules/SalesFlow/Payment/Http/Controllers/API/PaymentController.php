<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Payment\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Entities\Payment as PaymentModel;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Http\Resources\PaymentResource;
use App\Modules\SalesFlow\Payment\Services\PayFlow\PayFlowStarter;
use App\Modules\SalesFlow\Payment\Services\PayFlow\PayHasher;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaymentController
{
    public function requestLink(Cart $cart, Request $request, PayHasher $hasher): \Illuminate\Http\JsonResponse
    {
        $payment = (new PayFlowStarter($cart))
            ->init(
                $request->ip(),
                $request->redirect_url,
                $request->gateway
            );

        $link = route(
            'payment.redirect',
            [
                'payment' => $payment->id,
                'hash' => $hasher->makeHash($payment),
            ]
        );
        $payment_id = $payment->id;

        return JsonResponse::success(
            'لینک پرداخت ارسال شد.',
            compact('link', 'payment_id')
        );
    }

    public function check(PaymentBaseModel $payment, Request $request): \Illuminate\Http\JsonResponse
    {
        $status = $request->get('page') === 'success' ? PaymentStatus::PAID : PaymentStatus::UNPAID;

        if (! $this->isPaymentAccessible($payment, $status)) {
            return JsonResponse::forbidden(
                'زمان مجاز برای دسترسی به این صفحه تمام شده است.'
            );
        }

        return JsonResponse::success(
            'اطلاعات با موفقیت ارسال شد.',
            PaymentResource::make($payment)->toArray($request)
        );
    }

    private function isPaymentAccessible(Payment $payment, PaymentStatus $status): bool
    {
        return $payment->cart->user_id === UserService::userId() &&
            $payment->status === $status &&
            ! Carbon::parse($payment->updated_at)
                ->addMinutes(config('payment.check_payment_accessible_in_minute'))
                ->isPast();
    }
}
