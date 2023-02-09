<?php

namespace Modules\Platform\Http\Controllers;

use App\Services\ResponseFactory\JsonResponse;
use App\Services\ResponseFactory\WebResponse;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Platform\Entities\Module;
use Symfony\Component\HttpFoundation\Response;

class ModuleController extends Controller
{
    public function manage()
    {
        $modules = Module::all();
        return WebResponse::appView('module.platform.module.manage', compact('modules'));
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['parent_id'] = $data['parent_id'] == '0' ? null : $data['parent_id'];
        $module = Module::create($data);
        return WebResponse::redirectWithParameter('platform.module.edit', ['module' => $module->id]);
    }

    public function edit(Module $module)
    {
        $modules = Module::all();
        return WebResponse::appView('module.platform.module.edit', compact('module', 'modules'));
    }

    public function update(Request $request, Module $module)
    {
        $data = $request->all();
        if ($request->has('parent_id'))
            $data['parent_id'] = $data['parent_id'] == '0' ? null : $data['parent_id'];
        $module->update($data);
        return JsonResponse::json('ماژول با موفقیت بروزرسانی شد', Response::HTTP_ACCEPTED);
    }

    public function export(Request $request)
    {
        $exportData = Module::whereIn('id', $request->only('modules')['modules'])->get();
        $exportData = json_encode($exportData->toArray());

        $headers = [
            'Content-Description' => 'Export Setting',
            'Content-Type' => 'application/json',
        ];

        return response()->streamDownload(function () use ($exportData) {
            echo $exportData;
        }, date('Y-m-d_h:i:s') . '_modules-export.json', $headers);
    }

    public function delete(Module $module)
    {
        $module->delete();
        return JsonResponse::json('ماژول با موفقیت حذف شد', Response::HTTP_ACCEPTED);
    }
}
