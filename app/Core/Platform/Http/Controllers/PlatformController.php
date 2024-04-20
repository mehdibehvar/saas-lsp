<?php

namespace App\Core\Platform\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Enums\PlatformType;
use App\Core\Platform\Http\Filters\ModuleFilter;
use App\Core\Platform\Services\PlatformService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Core\Platform\Entities\Platform;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class PlatformController extends Controller
{
    public function list(Request $request)
    {
        $modules = (new ModuleFilter())
            ->get();
        $platformTypes = PlatformType::cases();
        $platformCounts = Platform::query()->groupBy('type')
            ->select('type', DB::raw('count(*) as total'))->toBase()->get();
        $platformCounts = $platformCounts->pluck('total', 'type');

        return WebResponse::view(
            'modules.core.platform.module.manage',
            compact('modules', 'platformTypes', 'platformCounts')
        );
    }

    public function edit(Platform $module)
    {
        return WebResponse::view('modules.core.platform.module.edit', compact('module'));
    }

    public function update(Request $request, Platform $module)
    {
        $module->update($request->all());

        Cache::delete('platform_modules');
        resolve(PlatformService::class)->getPlatforms();
        Cache::delete(config('modules.activators.database.cache-key'));

        return JsonResponse::json('ماژول با موفقیت بروزرسانی شد', Response::HTTP_ACCEPTED);
    }

    public function delete(Platform $module)
    {
        $module->delete();
        return JsonResponse::json('ماژول با موفقیت حذف شد', Response::HTTP_ACCEPTED);
    }
}
