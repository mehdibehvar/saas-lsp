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

namespace App\Modules\SalesFlow\Payment\Http\Controllers\API\V1;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Http\Resources\PaymentResource;
use App\Modules\SalesFlow\Payment\Services\PayFlow\PayFlowStarter;
use App\Modules\SalesFlow\Payment\Services\PayFlow\PayHasher;
use App\Modules\SalesFlow\Payment\Utilities\IsPaymentAccessible;
use Illuminate\Http\Request;

class PaymentController
{
    public function requestLink(
        Cart $cart,
        Gateway $gateway,
        Request $request,
        PayHasher $hasher
    ): \Illuminate\Http\JsonResponse {
        $payment = resolve(PayFlowStarter::class, compact('cart', 'gateway'))
            ->init($request->ip(), $request->redirect_url)
        ;

        $link = route(
            'payment.pay',
            [
                'payment' => $payment->id,
                'hash'    => $hasher->makeHash($payment),
            ]
        );
        $link = str_replace(
            'http://host.docker.internal',
            config('app.url'),
            $link
        );

        return JsonResponse::success(
            'لینک پرداخت ارسال شد.',
            [
                'link'       => $link,
                'payment_id' => $payment->id,
            ]
        );
    }

    public function check(Payment $payment, Request $request): \Illuminate\Http\JsonResponse
    {
        $status = 'success' === $request->get('page') ? PaymentStatus::PAID : PaymentStatus::UNPAID;

        if (!IsPaymentAccessible::check($payment, $status)) {
            return JsonResponse::forbidden(
                'زمان مجاز برای دسترسی به این صفحه تمام شده است.'
            );
        }

        return JsonResponse::success(
            'اطلاعات با موفقیت ارسال شد.',
            PaymentResource::make($payment)->toArray($request)
        );
    }
}
