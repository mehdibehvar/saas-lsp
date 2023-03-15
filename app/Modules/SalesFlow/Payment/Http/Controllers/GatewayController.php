<?php

namespace App\Modules\SalesFlow\Payment\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Http\Filters\GatewayFilter;
use App\Modules\SalesFlow\Payment\Validators\GatewayValidator;
use Illuminate\Http\Request;

class GatewayController
{
    public function list(Request $request)
    {
        $pageSize = $request->get('p') ?? config('pagination.default_per_page');
        $gateways = (new GatewayFilter)
            ->search($request->get('s'))
            ->orderBy('created_at', 'desc')
            ->paginate($pageSize);

        return WebResponse::appView('module.salesflow.gateway.list', compact('gateways'));
    }

    public function add()
    {
        return WebResponse::appView('module.salesflow.gateway.form');
    }

    public function createOrUpdate(Gateway $gateway, Request $request)
    {
        $validator = GatewayValidator::validateOrFail($request->all());

        $data = $validator->only(['name_en', 'name_fa', 'is_active', 'is_default', 'auth_info', 'driver']);
        $gateway->name_en = $data['name_en'];
        $gateway->name_fa = $data['name_fa'];
        $gateway->driver = $data['driver'];
        $gateway->is_active = isset($data['is_active']);
        $gateway->auth_info = Gateway::deserializeAuthInfo($data['auth_info']);
        $gateway->save();

        return JsonResponse::success('درگاه با موفقیت ذخیره شد.');
    }

    public function delete(Gateway $gateway)
    {
        $gateway->delete();

        return JsonResponse::success('درگاه با موفقیت حذف شد.');
    }

    public function selectDefault(Gateway $gateway)
    {
        Gateway::query()->update(['is_default' => 0]);

        $gateway->is_default = true;
        $gateway->save();

        return JsonResponse::success('درگاه مورد نظر به عنوان درگاه پیشفرض انتخاب شد.');
    }
}
