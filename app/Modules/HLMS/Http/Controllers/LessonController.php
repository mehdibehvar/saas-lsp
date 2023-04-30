<?php

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Lesson;
use App\Modules\HLMS\Http\Filters\LessonFilter;
use App\Modules\HLMS\Validators\LessonValidator;
use Illuminate\Http\Request;

class LessonController
{
    public function list(Request $request)
    {
        $lessons = (new LessonFilter)
            ->search($request->get('s'))
            ->orderBy('created_at', 'DESC')
            ->paginate($request->get('p') ?? config('pagination.default_per_page'));

        return WebResponse::appView(
            'modules.hlms.lesson.list',
            compact('lessons')
        );
    }

    public function add()
    {
        return WebResponse::appView('modules.hlms.lesson.form');
    }

    public function edit(Lesson $lesson)
    {
        return WebResponse::appView(
            'modules.hlms.lesson.form',
            compact('lesson')
        );
    }

    public function createOrUpdate(Request $request, Lesson $lesson)
    {
        $validator = LessonValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'module_id', 'name_en', 'name_fa',
                                     'description', 'order', 'is_active',
                                 ]);

        $lesson->created_by = UserService::userId();
        $lesson->module_id = $data['module_id'];
        $lesson->name_fa = $data['name_fa'];
        $lesson->name_en = $data['name_en'];
        $lesson->description = $data['description'] ?? null;
        $lesson->order = $data['order'] ?? 1;
        $lesson->is_active = isset($data['is_active']);
        $lesson->save();

        return JsonResponse::success('درس مورد نظر با موفقیت ذخیره شد.');
    }

    public function delete(Lesson $lesson)
    {
        if ($lesson->is_active) {
            return JsonResponse::success('شما نمی توانید این درس را حذف کنید.');
        }
        $lesson->delete();

        return JsonResponse::success('درس حذف شد.');
    }
}
