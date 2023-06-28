<?php

namespace App\Core\Platform\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\DotEnvEditor;
use App\Core\Platform\Entities\Platform;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Enums\SettingType;
use App\Core\Platform\Validators\CreateSettingValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Core\Platform\Entities\Setting;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ServicesController extends Controller
{
    public function list(Request $request)
    {
        $settings = Setting::query()
            ->where('module', 'platform')
            ->where('sub_module', 'services')
            ->get();
        $settings = $settings->groupBy('sub_module');
        $modules = Platform::query()->pluck('name_fa', 'slug')->toArray();

        return WebResponse::view('modules.core.platform.setting.list', compact('settings', 'modules', 'module'));
    }

}
