<?php

namespace App\Modules\HLMS\Http\Controllers\Front;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Lesson;
use App\Modules\HLMS\Entities\Module;
use App\Modules\HLMS\Entities\Section;
use App\Modules\HLMS\Entities\UserSection;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class CourseController
{
    public function toShow(Course $course)
    {
        $course->loadUserLogs(UserService::userId());
        $logs = $course->logs;

        // If the user has visited for the first time
        if ($logs->isEmpty()) {
            /* @var ?Module $module */
            $module = $course->modules()->first();
            /* @var ?Lesson $lesson */
            $lesson = $module?->lessons()->first();
            if (!$lesson) {
                abort(404);
            }

            return WebResponse::redirectWithParameter(
                'hlms.show',
                ['course' => $course->slug, 'lesson' => $lesson->id]
            );
        }

        /* @var ?UserSection $lastLog */
        $lastLog = $logs->sortByDesc('section_id')->first();

        // If the user has already seen the course
        $lesson = $lastLog->lesson;
        if ($lesson && !$lesson->isCompleted($logs)) {
            return WebResponse::redirectWithParameter(
                'hlms.show',
                ['course' => $course->slug, 'lesson' => $lesson->id]
            );
        }

        // If the lesson completed we should show next lesson.
        $module = $lastLog->module;
        if ($module && !$module->isCompleted($logs)) {
            /* @var ?Lesson $lesson */
            $lesson = $module->nextLesson($lesson);
            if ($lesson) {
                return WebResponse::redirectWithParameter(
                    'hlms.show',
                    ['course' => $course->slug, 'lesson' => $lesson->id]
                );
            }
        }

        // if the user complete the course
        if ($course->isCompleted($logs)) {
            return WebResponse::redirectWithParameter('hlms.completed', ['course' => $course->slug]);
        }

        // If the module completed we should show next module.
        /* @var Module $nextModule */
        $nextModule = $course->nextModule($module);
        /* @var Lesson $lesson */
        $lesson = $nextModule->lessons->first();

        return WebResponse::redirectWithParameter(
            'hlms.show',
            ['course' => $course->slug, 'lesson' => $lesson->id]
        );
    }

    public function show(Course $course, Lesson $lesson, Request $request)
    {
        $course->loadActiveRelations();

        /* @var Enrollment $enrollment */
        $enrollment = Enrollment::query()
            ->where('entity_type', '=', 'hlms_courses')
            ->where('entity_id', '=', $course->id)
            ->where('user_id', '=', UserService::userId())
            ->first();

        $sections = $lesson->sections()
            ->where('is_active', '=', 1)
            ->orderBy('order')
            ->whereHas('userSections', function (Builder $query) {
                $query->where('user_id', '=', UserService::userId())
                    ->whereNotNull('completed_at');
            })
            ->get();

        // get current section to show user
        // It will be null if the lesson is completed
        $currentSection = $lesson->sections
            ->whereNotIn('id', $sections->pluck('id')->toArray())
            ->first();

        $nextSection = null;
        if ($currentSection) {
            $sections->push($currentSection);
            $nextSection = $lesson->nextSection($currentSection);
        }

        $nextLesson = $lesson->module->nextLesson($lesson);

        if ($enrollment && $currentSection) {
            UserSection::visited($course, $currentSection, $enrollment, $request->ip());
        }

        $logs = $course->logs;

        return WebResponse::view(
            'modules.hlms.course.front.show',
            compact('course', 'lesson', 'sections',
                'nextSection', 'logs', 'nextLesson')
        );
    }

    public function courseCompleted(Course $course)
    {
        return WebResponse::view('modules.hlms.course.front.completed', compact('course'));
    }

    public function completedSection(Course $course, Section $section, Request $request)
    {
        $course->loadUserLogs(UserService::userId());

        /* @var Enrollment $enrollment */
        $enrollment = Enrollment::query()
            ->where('entity_type', '=', 'hlms_courses')
            ->where('entity_id', '=', $course->id)
            ->where('user_id', '=', UserService::userId())
            ->first();

        if (!$enrollment) {
            return JsonResponse::forbidden('شما به عنوان مدیر وارد شده اید لطفا دوره را برای حساب خود فعال کنید.');
        }
        UserSection::completed($course, $section, $enrollment, $request->ip());

        $lesson = $section->lesson;
        $completedSectionIds = $lesson->sections()
            ->where('is_active', '=', 1)
            ->orderBy('order')
            ->whereHas('userSections', function (Builder $query) {
                $query->where('user_id', '=', UserService::userId())
                    ->whereNotNull('completed_at');
            })
            ->pluck('id')->toArray();

        // get current section to show user
        // It will be null if the lesson is completed
        $currentSection = $lesson->sections
            ->whereNotIn('id', $completedSectionIds)
            ->first();

        // when current lesson is completed redirect user to next lesson.
        if (!$currentSection) {
            return JsonResponse::success('', ['backUrl' => route('hlms.toShow', ['course' => $course->slug])]);
        }

        UserSection::visited($course, $currentSection, $enrollment, $request->ip());

        $html = WebResponse::viewRender(
            'modules.hlms.course.front.partials._show-section-content',
            [
                'section' => $currentSection, 'course' => $course, 'logs' => $course->logs,
                'nextSection' => $lesson->nextSection($currentSection),
                'nextLesson' => $lesson->module->nextLesson($lesson),
            ]
        );

        return JsonResponse::success('', ['html' => $html]);
    }
}
