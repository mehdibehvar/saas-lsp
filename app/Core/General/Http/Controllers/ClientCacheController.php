<?php

namespace App\Core\General\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\ClientCacheCleaner;

class ClientCacheController
{
    public function cleanCache()
    {
        $cleaner = resolve(ClientCacheCleaner::class);

        if (!$cleaner->clean()) {
            return JsonResponse::serviceUnavailable(
                'ارتباط با کلاینت برقرار نشد! لطفا از صحت آدرس کلاینت و مقدار Client key در تنظیمات اطمینان پیدا کنید.'
            );
        }

        return JsonResponse::success('کش کلاینت با موفقیت پاک شد.');
    }
}
