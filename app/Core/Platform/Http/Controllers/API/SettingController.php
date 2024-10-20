<?php

namespace App\Core\Platform\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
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
            ->get(['id', 'key', 'value', 'type']);

        $settings->transform(function ($setting) {
            if (in_array($setting->key, [
                'logo_url',
                'logo_icon_url',
                'png_logo_url',
                'default_image_url',
                'pwa_icon-512-maskable',
                'pwa_icon-512',
                'pwa_icon-192-maskable',
                'pwa_icon-192',
            ])) {
                $setting->value = get_media_url(MediaTransformUtility::handle($setting, MediaCollectionEnum::IMAGE));
            }
            unset($setting->id);
            unset($setting->media);

            return $setting;
        });

        return JsonResponse::success('', SettingResource::collection($settings));
    }
}
