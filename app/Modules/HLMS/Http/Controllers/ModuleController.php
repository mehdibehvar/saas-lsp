<?php

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Module;
use App\Modules\HLMS\Http\Filters\ModuleFilter;
use App\Modules\HLMS\Validators\ModuleValidator;
use Illuminate\Http\Request;

class ModuleController
{
    public function list(Request $request)
    {
        $modules = (new ModuleFilter)
            ->search($request->get('s'))
            ->orderBy('created_at', 'DESC')
            ->paginate($request->get('p') ?? config('pagination.default_per_page'));

        return WebResponse::appView(
            'modules.hlms.module.list',
            compact('modules')
        );
    }

    public function add()
    {
        return WebResponse::appView('modules.hlms.module.form');
    }

    public function edit(Module $module)
    {
        return WebResponse::appView(
            'modules.hlms.module.form',
            compact('module')
        );
    }

    public function createOrUpdate(Request $request, Module $module)
    {
        $validator = ModuleValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'course_id', 'name_en', 'name_fa',
                                     'description', 'order', 'is_active',
                                 ]);

        $module->created_by = UserService::userId();
        $module->course_id = $data['course_id'];
        $module->name_en = $data['name_en'];
        $module->name_fa = $data['name_fa'];
        $module->description = $data['description'] ?? null;
        $module->order = $data['order'] ?? 1;
        $module->is_active = isset($data['is_active']);
        $module->save();

        return JsonResponse::success('ماژول مورد نظر با موفقیت ذخیره شد.');
    }

    public function delete(Module $module)
    {
        if ($module->is_active) {
            return JsonResponse::success('شما نمی توانید این ماژول را حذف کنید.');
        }
        $module->delete();

        return JsonResponse::success('ماژول حذف شد.');
    }
}
