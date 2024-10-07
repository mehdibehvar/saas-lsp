<?php

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Validators\CourseCalendarValidator;
use App\Modules\LMS\Product\Validators\Product\SetColorValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MetadataCourseController
{
    public function edit(Course $course)
    {
        return WebResponse::view(
            'modules.hlms.course.metadata',
            compact('course')
        );
    }

    public function uploadCalendar(Request $request, Course $course)
    {
        $validator = CourseCalendarValidator::validateOrFail($request->all());
        $calendar = json_decode($validator->get('file'), true);
        $title = $validator->get('title');

        $attachment = Attachment::createOrUpdate($calendar, $title);
        $url = Storage::url($attachment->url);

        $payload = $course->payload ?? [];
        $payload = array_merge($payload, ['calendar_url' => $url, 'calendar_title' => $title]);
        $course->payload = $payload;
        $course->save();

        return JsonResponse::success('ذخیره شد.');
    }

    public function setColor(Request $request, Course $course)
    {
        $validator = SetColorValidator::validateOrFail($request->all());
        $color = $validator->get('color');

        $payload = $course->payload ?? [];
        $payload = array_merge($payload, [
            'color' => $color,
        ]);
        $course->payload = $payload;
        $course->save();

        return JsonResponse::success('ذخیره شد.');
    }
}
