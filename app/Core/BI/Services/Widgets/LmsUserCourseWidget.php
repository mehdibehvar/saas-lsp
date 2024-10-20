<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\Course;
use App\Core\BI\Services\Types\Structure;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use Illuminate\Support\Facades\Vite;

class LmsUserCourseWidget extends BaseWidget implements WidgetTabable
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('course', 'course', 'دوره‌های من');
    }

    public function course(): Course
    {
        $enrollments = Enrollment::query()
            ->select(['id', 'entity_type', 'entity_id', 'progress_percent'])
            ->has('entity')
            ->where('type', '=', EnrollmentType::Product->value)
            ->where('user_id', '=', $this->user->id)
            ->where('is_active', '=', true)
            ->with(['entity:id,slug,title,meta,cache'])
            ->orderByDesc('last_log_date')
            ->limit(2)
            ->get();

        $course = (new Course());

        foreach ($enrollments as $enrollment) {
            $bannerUrl = get_media_url($enrollment->entity->banner);
            $course->addCourse(
                $enrollment->entity->title,
                ! empty($enrollment->entity->meta['color']) ? $enrollment->entity->meta['color'] : ColorEnum::Primary->toVarName(),
                (int) $enrollment->progress_percent,
                route('course.chapters', $enrollment->entity->slug),
                route('course.resume', $enrollment->entity->slug),
                $bannerUrl !== '' ? $bannerUrl : null,
                Vite::asset('resources/assets/img/thumbnail.png')
            );
        }

        $course->moreCourseUrl(route('me.enrollment.list'));

        return $course;
    }
}
