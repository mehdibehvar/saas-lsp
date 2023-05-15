<?php

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Module;
use App\Modules\HLMS\Entities\Section;
use App\Modules\HLMS\Http\Filters\SectionFilter;
use App\Modules\HLMS\Validators\SectionValidator;
use Illuminate\Http\Request;

class SectionController
{
    public function list(Request $request)
    {
        $sections = (new SectionFilter)
            ->search($request->get('s'))
            ->orderBy('created_at', 'DESC')
            ->paginate($request->get('p') ?? config('pagination.default_per_page'));

        return WebResponse::view(
            'section.hlms.section.list',
            compact('sections')
        );
    }

    public function edit(Section $section)
    {
        $lesson = $section->lesson;
        $module = $section->lesson->module;
        $course = $section->lesson->module->course;

        return WebResponse::view(
            'modules.hlms.section.edit',
            compact('section', 'lesson', 'module', 'course')
        );
    }

    public function createOrUpdate(Request $request, Section $section)
    {
        $validator = SectionValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'lesson_id', 'exam_id', 'name_en',
                                     'name_fa', 'content', 'is_active',
                                 ]);

        $section->created_by = UserService::userId();
        $section->lesson_id = $data['lesson_id'];
        $section->exam_id = $data['exam_id'] ?? null;
        $section->name_en = $data['name_en'];
        $section->name_fa = $data['name_fa'];
        $section->content = $data['content'] ?? null;
        $section->order = $section->order ?? Section::getNextOrder($data['lesson_id']);
        $section->is_active = isset($data['is_active']);
        $section->save();

        return JsonResponse::success('سکشن مورد نظر با موفقیت ذخیره شد.');
    }

    public function delete(Section $section)
    {
        if ($section->is_active) {
            return JsonResponse::success('شما نمی توانید این سکشن را حذف کنید.');
        }
        $section->delete();

        return JsonResponse::success('سکشن حذف شد.');
    }
}
