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

namespace App\Modules\SalesFlow\Payment\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\CartData;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\Exceptions\CartBuilderExceptions;
use App\Modules\SalesFlow\Cart\Services\CouponApplier\CouponApplierException;
use App\Modules\SalesFlow\Cart\Validators\AddToCartValidator;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Services\PayFlow\PayHasher;
use App\Modules\SalesFlow\Payment\Services\QuickPay\QuickPay;
use App\Modules\SalesFlow\Payment\Utilities\GatewayConfigs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class QuickPayController
{
    /**
     * GET
     * /salesflow/payment/quick/pay/1/?entity_type=lms_products&entity_id=93&backUrl=http://team.7learn.localhost.
     */
    public function qPay(Request $request, Gateway $gateway)
    {
        $validator = AddToCartValidator::validateOrFail($request->all());
        $entity    = EntitiesMap::getEntity($validator->get('entity_type'), $validator->get('entity_id'));
        $cartData  = (new CartData($entity, Auth::user(), $request->ip()))
            ->setQuantity($validator->get('quantity', 1))
            ->setHidden(true)
        ;
        if (!GatewayConfigs::isInstallmentPaymentAvailable($gateway) || GatewayConfigs::isDiscountAvailable($gateway)) {
            $cartData->setCouponLabel($validator->get('coupon'));
        }
        $backUrl = $request->has('backUrl') ? $request->get('backUrl') : $request->header('referer');
        Cookie::queue('payment_back_url', $backUrl, 60 * 24);

        try {
            $payment = resolve(QuickPay::class)
                ->handle($cartData, $gateway, $backUrl, $request->ip());
        } catch (CartBuilderExceptions|CouponApplierException $e) {
            return WebResponse::redirectFailed($backUrl, $e->getMessage());
        }

        return redirect()
            ->route(
                'payment.pay',
                [
                    'payment' => $payment->id,
                    'hash'    => resolve(PayHasher::class)->makeHash($payment),
                ]
            );
    }
}
