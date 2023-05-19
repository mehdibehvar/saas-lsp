<?php

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Module;
use App\Modules\HLMS\Http\Filters\ModuleFilter;
use App\Modules\HLMS\Validators\ModuleValidator;
use Illuminate\Http\Request;

class ModuleController
{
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
        $module->order = $module->order ?? Module::getNextOrder($data['course_id']);
        $module->is_active = isset($data['is_active']);
        $module->save();

        $html = Course::getCourseContent($module->course, $module->id);

        return JsonResponse::success(
            'ماژول مورد نظر با موفقیت ذخیره شد.',
            compact('html')
        );
    }

    public function delete(Module $module)
    {
        $module->delete();
        $html = Course::getCourseContent($module->course, $module->id);

        return JsonResponse::success('ماژول حذف شد.', compact('html'));
    }
}
