<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Events\CourseCreated;
use App\Modules\HLMS\Events\CourseUpdated;
use App\Modules\HLMS\Http\Filters\CourseFilter;
use App\Modules\HLMS\Validators\CourseValidator;
use Illuminate\Http\Request;

class CourseController
{
    public function list(Request $request)
    {
        $courses = (new CourseFilter())
            ->search($request->get('s'))
            ->status($request->get('status'))
            ->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        if ($request->ajax()) {
            return JsonResponse::json('', 200, [
                'products' => $courses,
            ]);
        }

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
        $data      = $validator->only([
            'slug', 'name_en', 'name_fa', 'is_sequential',
            'description', 'teachers', 'price', 'status',
        ]);
        $user = UserService::user();

        $course->created_by    = $user->id;
        $course->slug          = $data['slug'];
        $course->name_en       = $data['name_en'];
        $course->name_fa       = $data['name_fa'];
        $course->description   = $data['description'] ?? null;
        $course->teachers      = $data['teachers']    ?? null;
        $course->price         = $data['price'];
        $course->status        = $data['status'];
        $course->is_sequential = isset($data['is_sequential']);
        $course->save();

        if ($course->wasRecentlyCreated) {
            event(new CourseCreated($course, $user));
        } else {
            event(new CourseUpdated($course, $user));
        }

        return JsonResponse::success('دوره مورد نظر با موفقیت ذخیره شد.');
    }

    public function delete(Course $course)
    {
        $course->delete();

        return JsonResponse::success('دوره حذف شد.');
    }

    public function getForSelect(Request $request)
    {
        $searchKey = $request->get('s');
        $key       = $request->get('key', 'id');
        $value     = $request->get('value', 'name_fa');

        $data = Course::query()
            ->search($searchKey)
            ->select(["{$key} as key", "{$value} as value"])
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        return JsonResponse::success('', compact('data'));
    }
}
