<?php

namespace App\Core\Platform\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Enums\PlatformType;
use App\Core\Platform\Http\Filters\ModuleFilter;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Core\Platform\Entities\Platform;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class PlatformController extends Controller
{
    public function management(Request $request)
    {
        $modules = (new ModuleFilter())
            ->with('parent')
            ->byType($request->get('type'))
            ->get();
        $platformTypes = PlatformType::cases();
        $platformCounts = Platform::groupBy('type')->select('type', DB::raw('count(*) as total'))->toBase()->get();
        $platformCounts = $platformCounts->pluck('total', 'type');
        return WebResponse::appView('modules.core.platform.module.manage', compact('modules', 'platformTypes', 'platformCounts'));
    }

    public function edit(Platform $module)
    {
        return WebResponse::appView('modules.core.platform.module.edit', compact('module'));
    }

    public function update(Request $request, Platform $module)
    {
        $module->update($request->all());

        Cache::delete('platform_modules');
        Cache::forever('platform_modules', Platform::all());

        return JsonResponse::json('ماژول با موفقیت بروزرسانی شد', Response::HTTP_ACCEPTED);
    }

    public function export(Request $request)
    {
        $exportData = Platform::whereIn('id', $request->only('modules')['modules'])->get();
        $exportData = json_encode($exportData->toArray());

        $headers = [
            'Content-Description' => 'Export Setting',
            'Content-Type' => 'application/json',
        ];

        return response()->streamDownload(function () use ($exportData) {
            echo $exportData;
        }, date('Y-m-d_h:i:s') . '_modules-export.json', $headers);
    }

    public function import(Request $request)
    {
        $modules = json_decode($request->file('import')->getContent(), true);
        foreach ($modules as $module) {
            $oldModule = Platform::where('name_en', $module['name_en'])->orWhere('slug', $module['slug'])->first();
            unset($module['id'], $module['created_at'], $module['updated_at']);

            if ($request->get('update') == 'true' && !is_null($oldModule))
                Platform::where('id', $oldModule->id)->update($module);

            if (
                $request->get('update') == 'false' && is_null($oldModule) ||
                $request->get('update') == 'true' && is_null($oldModule)
            )
                Platform::create($module);

        }
        return WebResponse::redirect('platform.module.management');
    }

    public function delete(Platform $module)
    {
        $module->delete();
        return JsonResponse::json('ماژول با موفقیت حذف شد', Response::HTTP_ACCEPTED);
    }

    public function flush(Request $request)
    {
        $exportData = Platform::whereIn('id', $request->only('modules')['modules'])->delete();
        return WebResponse::redirect('platform.module.management');
    }

    public function autoFetch()
    {
        Artisan::call('module:persist-to-table');
        return JsonResponse::json('ماژول ها با موفقیت واکشی شدن', Response::HTTP_ACCEPTED);
    }

    public function resetFactory()
    {
        Platform::truncate();
        Artisan::call('module:persist-to-table');
        return JsonResponse::json('تمام ماژول ها به حالت پیشفرض بگشتند!', Response::HTTP_ACCEPTED);
    }
}
