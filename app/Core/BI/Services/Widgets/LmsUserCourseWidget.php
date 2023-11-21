<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Types\CourseType;
use App\Core\BI\Services\Types\Structure;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;

class LmsUserCourseWidget extends BaseWidget implements WidgetTabable
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('course', 'course', 'دوره‌های من');
    }

    public function course(): CourseType
    {
        $enrollments = Enrollment::query()
            ->select(['id', 'entity_type', 'entity_id', 'progress_percent'])
            ->where('type', '=', EnrollmentType::Product->value)
            ->where('user_id', '=', $this->userId)
            ->where('is_active', '=', true)
            ->with(['entity:id,slug,title,meta,teachers'])
            ->orderByDesc('last_log_date')
            ->limit(2)
            ->get();

        $course = (new CourseType());

        foreach ($enrollments as $enrollment) {
            $course->addCourse(
                $enrollment->entity->title,
                ! empty($enrollment->entity->color) ? $enrollment->entity->color : 'var(--primary)',
                (int) $enrollment->progress_percent,
                $enrollment->entity->chapters_url,
                $enrollment->entity->screen_url,
                ! empty($enrollment->entity->icon_single_color) ? $enrollment->entity->icon_single_color : null,
                $enrollment->entity->mainTeacher()?->full_name,
            );
        }

        $course->moreCourseUrl(route('me.enrollment.list'));

        return $course;
    }
}