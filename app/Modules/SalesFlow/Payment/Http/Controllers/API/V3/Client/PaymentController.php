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

namespace App\Modules\SalesFlow\Payment\Http\Controllers\API\V3\Client;

use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\CartData;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\Exceptions\CartBuilderExceptions;
use App\Modules\SalesFlow\Cart\Services\CouponApplier\CouponApplierException;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Http\Requests\V3\Client\AddToCartRequest;
use App\Modules\SalesFlow\Payment\Http\Requests\V3\Client\PaymentStoreRequest;
use App\Modules\SalesFlow\Payment\Http\Requests\V3\Client\PaymentUpdateRequest;
use App\Modules\SalesFlow\Payment\Http\Transformers\V3\Client\PaymentTransformer;
use App\Modules\SalesFlow\Payment\Repositories\PaymentRepository;
use App\Modules\SalesFlow\Payment\Services\PayFlow\PayHasher;
use App\Modules\SalesFlow\Payment\Services\QuickPay\QuickPay;
use App\Modules\SalesFlow\Payment\Utilities\GatewayConfigs;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class PaymentController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(
            resolve(PaymentRepository::class),
            resolve(PaymentTransformer::class)
        );
    }

    /* // in base controller we have index method
       // If you want to overwrite index method un-comment it:
    public function index(Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::index($request);
    }
    */

    /* // in base controller we have keyValList method
       // If you want to overwrite keyValList method un-comment it:
    public function keyValList(string $field, Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::keyValList($field, $request);
    }
    */

    /* // in base controller we have show method
       // If you want to overwrite show method un-comment it:
    public function show(int $id, Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::show($id, $request);
    }
    */

    public function store(PaymentStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, PaymentUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $id): JsonResponse
    {
        $this->repository->delete($id);

        return $this->response->success();
    }

    /* // in base controller we have signal method
       // If you want to overwrite signal method un-comment it:
    public function signal(int $id, string $type): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::signal($id, $type);
    }
    */

    /**
     * GET
     * api/client/v3/salesflow/payment/quick/pay/?entity_type=lms_products&entity_id=72.
     */
    public function qPay(AddToCartRequest $request, PayHasher $hasher, Gateway $gateway)
    {
        $entity   = EntitiesMap::getEntity($request->get('entity_type'), $request->get('entity_id'));
        $cartData = (new CartData($entity, Auth::user(), $request->ip()))
            ->setQuantity($request->get('quantity', 1))
            ->setHidden(true)
        ;
        if (!GatewayConfigs::isInstallmentPaymentAvailable($gateway) || GatewayConfigs::isDiscountAvailable($gateway)) {
            $cartData->setCouponLabel($request->get('coupon'));
        }
        $backUrl = $request->has('backUrl') ? $request->get('backUrl') : $request->header('referer');
        Cookie::queue('payment_back_url', $backUrl, 60 * 24);

        try {
            $payment = resolve(QuickPay::class)
                ->handle($cartData, $gateway, $backUrl, $request->ip());
        } catch (CartBuilderExceptions|CouponApplierException $exception) {
            Log::error($exception->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));

            return $this->response->failed($exception->getMessage(), HttpResponse::HTTP_UNPROCESSABLE_ENTITY);
        }

        return $this->response->success([
            'link' => route(
                'payment.pay',
                [
                    'payment' => $payment->id,
                    'hash'    => $hasher->makeHash($payment),
                ]
            ),
            'payment_id' => $payment->id,
        ]);
    }
}
