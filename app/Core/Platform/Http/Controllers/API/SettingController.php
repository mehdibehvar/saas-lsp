<?php

namespace App\Core\Platform\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Http\Resources\API\V1\SettingResource;
use App\Core\Platform\Validators\ApiSettingValidator;
use Illuminate\Http\Request;

class SettingController
{
    public function list(Request $request)
    {
        $validator = ApiSettingValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }
        $keys = $validator->get('keys');
        $settings = Setting::query()
            ->whereIn('key', $keys)
            ->get(['key', 'value', 'type']);


        return JsonResponse::success('', SettingResource::collection($settings));
    }
}
