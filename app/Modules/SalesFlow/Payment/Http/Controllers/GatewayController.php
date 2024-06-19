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

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Http\Filters\GatewayFilter;
use App\Modules\SalesFlow\Payment\Http\Transformers\GatewayTransformer;
use App\Modules\SalesFlow\Payment\Validators\GatewayValidator;
use Illuminate\Http\Request;

class GatewayController
{
    public function list(Request $request)
    {
        $gateways = (new GatewayFilter())
            ->search($request->get('s'))
            ->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        $gateways = GatewayTransformer::collection($request, $gateways);

        return WebResponse::view(
            'modules.salesflow.gateway.list',
            compact('gateways')
        );
    }

    public function add()
    {
        return WebResponse::view('modules.salesflow.gateway.form');
    }

    public function createOrUpdate(Gateway $gateway, Request $request)
    {
        $validator          = GatewayValidator::validateOrFail($request->all());
        $gateway->name_en   = $validator->get('name_en');
        $gateway->name_fa   = $validator->get('name_fa');
        $gateway->driver    = $validator->get('driver');
        $gateway->is_active = $validator->get('is_active', false) ? 1 : 0;
        $gateway->auth_info = $validator->get('auth_info');
        $gateway->auth_info->add(
            'isInstallmentPaymentAvailable',
            $isInstallmentPaymentAvailable = (bool) $validator->get('isInstallmentPaymentAvailable', false)
        );
        $gateway->auth_info->add(
            'isDiscountAvailable',
            $validator->get('isDiscountAvailable', false) && $isInstallmentPaymentAvailable
        );
        $gateway->auth_info->add(
            'feePercentage',
            (bool) $validator->get('feePercentage', false)
        );
        $gateway->save();

        return JsonResponse::success('درگاه با موفقیت ذخیره شد.');
    }

    public function delete(Gateway $gateway)
    {
        $gateway->delete();

        return JsonResponse::success('درگاه با موفقیت حذف شد.');
    }

    public function setDefault(Gateway $gateway)
    {
        // TODO: It is not possible to select the Snap gateway as the default gateway.
        Gateway::query()->update([
            'is_default' => 0,
        ]);

        $gateway->is_default = true;
        $gateway->save();

        return JsonResponse::success('درگاه مورد نظر به عنوان درگاه پیشفرض انتخاب شد.');
    }
}
