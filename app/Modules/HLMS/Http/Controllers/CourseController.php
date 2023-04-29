<?php

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Http\Filters\CourseFilter;
use App\Modules\HLMS\Validators\CourseValidator;
use Illuminate\Http\Request;

class CourseController
{
    public function list(Request $request)
    {
        $courses = (new CourseFilter)
            ->search($request->get('s'))
            ->status($request->get('status'))
            ->orderBy('created_at', 'DESC')
            ->paginate($request->get('p') ?? config('pagination.default_per_page'));

        return WebResponse::appView(
            'module.hlms.course.list',
            compact('courses')
        );
    }

    public function add()
    {
        return WebResponse::appView('module.hlms.course.form');
    }

    public function edit(Course $course)
    {
        return WebResponse::appView(
            'module.hlms.course.form',
            compact('course')
        );
    }

    public function createOrUpdate(Request $request, Course $course)
    {
        $validator = CourseValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'slug', 'name_en', 'name_fa',
                                     'description', 'teachers', 'price', 'status',
                                 ]);

        $course->created_by = UserService::userId();
        $course->slug = $data['slug'];
        $course->name_en = $data['name_en'];
        $course->name_fa = $data['name_fa'];
        $course->description = $data['description'] ?? null;
        $course->teachers = $data['teachers'] ?? null;
        $course->price = $data['price'];
        $course->status = $data['status'];
        $course->save();

        return JsonResponse::success('دوره مورد نظر با موفقیت ذخیره شد.');
    }

    public function delete(Course $course)
    {
        if (! $course->status->isDraft()) {
            return JsonResponse::success('شما نمی توانید این دوره را حذف کنید.');
        }
        $course->delete();

        return JsonResponse::success('دوره حذف شد.');
    }
}
