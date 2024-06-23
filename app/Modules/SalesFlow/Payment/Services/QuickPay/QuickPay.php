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

namespace App\Modules\SalesFlow\Payment\Services\QuickPay;

use App\Modules\SalesFlow\Cart\Services\CartBuilder\CartBuilder;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\CartData;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\Exceptions\CartBuilderExceptions;
use App\Modules\SalesFlow\Cart\Services\CouponApplier\CouponApplierException;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;
use App\Modules\SalesFlow\Payment\Services\PayFlow\PayFlowStarter;
use App\Modules\SalesFlow\Payment\Utilities\GatewayConfigs;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Contracts\Container\CircularDependencyException;
use Prettus\Validator\Exceptions\ValidatorException;

class QuickPay
{
    /**
     * @throws CircularDependencyException
     * @throws CouponApplierException
     * @throws CartException
     * @throws BindingResolutionException
     * @throws CartBuilderExceptions|ValidatorException
     */
    public function handle(QuickPayDto $data): Payment
    {
        $cartData = (new CartData($data->entity, $data->user, $data->requestIp))
            ->setQuantity($data->quantity)
            ->setHidden(true)
        ;
        if (!GatewayConfigs::isInstallmentPaymentAvailable($data->gateway)
            || GatewayConfigs::isDiscountAvailable($data->gateway)
        ) {
            $cartData->setCouponLabel($data->coupon);
        }

        $response = resolve(CartBuilder::class, compact('cartData'))->build();

        return resolve(PayFlowStarter::class, [
            'cart'    => $response->getCart(),
            'gateway' => $data->gateway,
        ])
            ->init($data->requestIp, $data->backUrl)
        ;
    }
}
