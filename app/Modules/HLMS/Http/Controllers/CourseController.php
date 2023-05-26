<?php

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Quiz;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Lesson;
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

        return WebResponse::view(
            'modules.hlms.course.list',
            compact('courses')
        );
    }

    public function screen(Course $course)
    {
        $course->load(['modules', 'modules.lessons', 'modules.lessons.sections']);

        return WebResponse::view(
            'modules.hlms.course.screen',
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
        $course->delete();

        return JsonResponse::success('دوره حذف شد.');
    }

    public function show($slug, Lesson $lesson)
    {
        /* @var Course $course */
        $course = Course::query()
            ->with(['modules', 'modules.lessons'])
            ->where('slug', '=', $slug)
            ->first();
        if (!$course) {
            return abort(404);
        }
        $user = UserService::user();
        if (
            !$course->isUserSubscribe($user->id) &&
            !$user->hasRole(['hlms_manager', 'hlms_supervisor', 'hlms_editor', 'hlms_author', 'hlms_reader'])
        ) {
            return abort(403);
        }
        $lesson->load(['sections', 'sections.quizzes']);
        $currentSection = $lesson->sections->first();
        $quiz = Quiz::query()->where('entity_type', '=', 'Section')
            ->where('entity_id', '=', $currentSection->id)->first();

        return WebResponse::view(
            'modules.hlms.course.show',
            compact('course', 'lesson', 'currentSection', 'quiz')
        );
    }
}
