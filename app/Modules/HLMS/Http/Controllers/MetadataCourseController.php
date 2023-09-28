<?php

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Validators\CourseCalendarValidator;
use App\Modules\LMS\Product\Validators\Product\SetColorValidator;
use App\Modules\LMS\Product\Validators\Product\UploadBannerValidator;
use App\Modules\LMS\Product\Validators\Product\UploadCatalogueValidator;
use App\Modules\LMS\Product\Validators\Product\UploadIntroVideoValidator;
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

    public function uploadBanner(Request $request, Course $course)
    {
        $validator = UploadBannerValidator::validateOrFail($request->all());
        $banner = json_decode($validator->get('file'), true);
        $title = $validator->get('title');

        $attachment = Attachment::createOrUpdate($banner, $title);
        $url = Storage::url($attachment->url);

        $payload = $course->payload ?? [];
        $payload = array_merge($payload, ['banner_url' => $url, 'banner_title' => $title]);
        $course->payload = $payload;
        $course->save();

        return JsonResponse::success('ذخیره شد.');
    }

    public function uploadIntroVideo(Request $request, Course $course)
    {
        $validator = UploadIntroVideoValidator::validateOrFail($request->all());
        $video = json_decode($validator->get('file'), true);
        $title = $validator->get('title');

        $attachment = Attachment::createOrUpdate($video, $title);
        $url = Storage::url($attachment->url);

        $payload = $course->payload ?? [];
        $payload = array_merge($payload, ['intro_video' => $url, 'intro_video_title' => $title]);
        $course->payload = $payload;
        $course->save();

        return JsonResponse::success('ذخیره شد.');
    }

    public function uploadCatalogue(Request $request, Course $course)
    {
        $validator = UploadCatalogueValidator::validateOrFail($request->all());
        $catalogue = json_decode($validator->get('file'), true);
        $title = $validator->get('title');

        $attachment = Attachment::createOrUpdate($catalogue, $title);
        $url = Storage::url($attachment->url);

        $payload = $course->payload ?? [];
        $payload = array_merge($payload, ['catalogue_url' => $url, 'catalogue_title' => $title]);
        $course->payload = $payload;
        $course->save();

        return JsonResponse::success('ذخیره شد.');
    }

    public function setColor(Request $request, Course $course)
    {
        $validator = SetColorValidator::validateOrFail($request->all());
        $color = $validator->get('color');
        $iconSingleColorUrl = $iconMultiColorUrl = null;

        if ($validator->get('icon_single_color')) {
            $file = json_decode($validator->get('icon_single_color'), true);
            $attachment = Attachment::createOrUpdate($file);
            $iconSingleColorUrl = Storage::url($attachment->url);
        }

        if ($validator->get('icon_multi_color')) {
            $file = json_decode($validator->get('icon_multi_color'), true);
            $attachment = Attachment::createOrUpdate($file);
            $iconMultiColorUrl = Storage::url($attachment->url);
        }

        $payload = $course->payload ?? [];
        $payload = array_merge($payload, [
            'icon_single_color' => $iconSingleColorUrl,
            'icon_multi_color' => $iconMultiColorUrl,
            'color' => $color,
        ]);
        $course->payload = $payload;
        $course->save();

        return JsonResponse::success('ذخیره شد.');
    }
}
