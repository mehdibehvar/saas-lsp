<?php

namespace App\Modules\SalesFlow\Payment\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\CartData;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\Exceptions\CartBuilderExceptions;
use App\Modules\SalesFlow\Cart\Services\CouponApplier\CouponApplierException;
use App\Modules\SalesFlow\Cart\Validators\AddToCartValidator;
use App\Modules\SalesFlow\Payment\Services\PayFlow\PayHasher;
use App\Modules\SalesFlow\Payment\Services\QuickPay\QuickPay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class QuickPayController
{
    /**
     * GET
     * /salesflow/payment/direct/request/?entity_type=lms_products&entity_id=72
     */
    public function qPay(Request $request)
    {
        $validator = AddToCartValidator::validateOrFail($request->all());
        $entity = EntitiesMap::getEntity($validator->get('entity_type'), $validator->get('entity_id'));
        $cartData = (new CartData($entity, UserService::user(), $request->ip()))
            ->setQuantity($validator->get('quantity', 1))
            ->setCouponLabel($validator->get('coupon'))
        ;
        $backUrl = $request->has('backUrl') ? $request->get('backUrl') : $request->header('referer');
        Cookie::queue('payment_back_url', $backUrl, 60 * 24);

        try {
            $payment = resolve(QuickPay::class)->handle($cartData, $backUrl, $request->ip());
        } catch (CartBuilderExceptions|CouponApplierException $e) {
            return WebResponse::redirectFailed($backUrl, $e->getMessage());
        }

        return redirect()
            ->route(
                'payment.pay',
                ['payment' => $payment->id, 'hash' => resolve(PayHasher::class)->makeHash($payment)]
            );
    }
}
