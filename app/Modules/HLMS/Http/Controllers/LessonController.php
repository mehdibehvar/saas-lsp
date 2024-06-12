<?php

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Lesson;
use App\Modules\HLMS\Validators\LessonValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LessonController
{
    public function createOrUpdate(Request $request, Lesson $lesson)
    {
        $validator = LessonValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'module_id', 'name_en', 'name_fa', 'is_published',
                                     'description', 'order', 'is_active',
                                 ]);

        $lesson->created_by = Auth::user()->id;
        $lesson->module_id = $data['module_id'];
        $lesson->name_fa = $data['name_fa'];
        $lesson->name_en = $data['name_en'];
        $lesson->description = $data['description'] ?? null;
        $lesson->order = $lesson->order ?? Lesson::getNextOrder($data['module_id']);
        $lesson->is_active = isset($data['is_active']);
        $lesson->is_published = isset($data['is_active']) && isset($data['is_published']);
        $lesson->save();

        $html = Course::getCourseContent($lesson->module->course, $lesson->module_id, $lesson->id);

        return JsonResponse::success(
            'درس مورد نظر با موفقیت ذخیره شد.',
            compact('html')
        );
    }

    public function delete(Lesson $lesson)
    {
        $lesson->delete();
        $html = Course::getCourseContent($lesson->module->course, $lesson->module_id, $lesson->id);

        return JsonResponse::success('درس حذف شد.', compact('html'));
    }
}
