<?php

namespace App\Core\Platform\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Enums\PlatformType;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Core\Platform\Entities\Platform;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class PlatformController extends Controller
{
    public function management()
    {
        $modules = Platform::all();
        $routes = Route::getRoutes()->getRoutesByName();
        $platformTypes = PlatformType::cases();
        foreach ($routes as $name => $collection)
            $routeNames[$name] = implode(',', $collection->methods());

        return WebResponse::appView('module.core.platform.module.manage', compact('modules', 'routeNames', 'platformTypes'));
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['parent_id'] = $data['parent_id'] == '0' ? null : $data['parent_id'];
        $data['route_name'] = $data['route_name'][0];
        $module = Platform::create($data);

        return JsonResponse::json('ماژول با موفقیت ایجاد شد', Response::HTTP_ACCEPTED, [
            'backUrl' => \route('platform.module.edit', ['module' => $module->id])
        ]);
    }

    public function edit(Platform $module)
    {
        $modules = Platform::all();
        $routes = Route::getRoutes()->getRoutesByName();
        foreach ($routes as $name => $collection)
            $routeNames[$name] = implode(',', $collection->methods());

        return WebResponse::appView('module.core.platform.module.edit', compact('module', 'modules', 'routeNames'));
    }

    public function update(Request $request, Platform $module)
    {
        $data = $request->all();
        if ($request->has('parent_id'))
            $data['parent_id'] = $data['parent_id'] == '0' ? null : $data['parent_id'];
        $module->update($data);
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
        return WebResponse::redirect('platform.module.manage');
    }

    public function delete(Platform $module)
    {
        $module->delete();
        return JsonResponse::json('ماژول با موفقیت حذف شد', Response::HTTP_ACCEPTED);
    }

    public function flush(Request $request)
    {
        $exportData = Platform::whereIn('id', $request->only('modules')['modules'])->delete();
        return WebResponse::redirect('platform.module.manage');
    }
}
