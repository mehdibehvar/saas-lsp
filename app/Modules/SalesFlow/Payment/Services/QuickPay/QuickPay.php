<?php

namespace App\Modules\SalesFlow\Payment\Services\QuickPay;

use App\Modules\SalesFlow\Cart\Services\CartBuilder\CartBuilder;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\CartData;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\Exceptions\CartBuilderExceptions;
use App\Modules\SalesFlow\Cart\Services\CouponApplier\CouponApplierException;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;
use App\Modules\SalesFlow\Payment\Services\PayFlow\PayFlowStarter;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Contracts\Container\CircularDependencyException;

class QuickPay
{
    /**
     * @throws CircularDependencyException
     * @throws CouponApplierException
     * @throws CartException
     * @throws BindingResolutionException
     * @throws CartBuilderExceptions
     */
    public function handle(
        CartData $cartData,
        Gateway  $gateway,
        string   $backUrl,
        string   $requestIp
    ): Payment {
        $response = resolve(CartBuilder::class, compact('cartData'))->build();

        return resolve(PayFlowStarter::class, ['cart' => $response->getCart(), 'gateway' => $gateway])
            ->init($requestIp, $backUrl);
    }
}
