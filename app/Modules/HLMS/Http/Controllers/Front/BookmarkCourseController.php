<?php

namespace App\Modules\HLMS\Http\Controllers\Front;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Http\Filters\Front\BookmarkCourseFilter;
use Illuminate\Http\Request;

class BookmarkCourseController
{
    public function list(Course $course, Request $request)
    {
        $bookmarks = (new BookmarkCourseFilter($course))
            ->search($request->get('s'))
            ->orderByDesc('created_at')
            ->paginate($request->get('per_page') ?? config('pagination.default_per_page'));

        return WebResponse::view('modules.hlms.course.front.bookmark', compact('bookmarks', 'course'));
    }
}
