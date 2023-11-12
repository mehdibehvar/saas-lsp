<?php

namespace App\Core\Platform\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Http\Resources\API\V1\AppInitResource;
use App\Core\Platform\Validators\ApiSettingValidator;
use Illuminate\Http\Request;

class AppInitController
{
    public function index(Request $request)
    {
        return JsonResponse::success('', AppInitResource::make([]));
    }
}
