<?php

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\HLMS\Entities\Course;

class MetadataCourseController
{
    public function edit(Course $course)
    {
        return WebResponse::view('modules.hlms.course.metadata', compact('course'));
    }

    public function uploadCatalogue(Course $course)
    {

    }

    public function uploadBanner(Course $course)
    {

    }

    public function uploadIntroVideo(Course $course)
    {

    }

    public function setColor()
    {

    }
}
