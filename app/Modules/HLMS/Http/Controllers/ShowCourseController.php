<?php

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Lesson;
use App\Modules\HLMS\Entities\Module;
use App\Modules\HLMS\Entities\Section;
use App\Modules\HLMS\Entities\Subscription;
use App\Modules\HLMS\Entities\UserSection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ShowCourseController
{
    public function toShow(Course $course)
    {
        $logs = UserSection::query()
            ->where('user_id', '=', UserService::userId())
            ->where('course_id', '=', $course->id)
            ->get();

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

        // if the user complete the course
        if ($course->isCompleted($logs)) {
            return WebResponse::redirectWithParameter('hlms.completed', ['course' => $course->slug]);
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
            /* @var Lesson $lesson */
            $lesson = $module->lessons->where('order', '>', $lesson->order)->first();

            if ($lesson) {
                return WebResponse::redirectWithParameter(
                    'hlms.show',
                    ['course' => $course->slug, 'lesson' => $lesson->id]
                );
            }
        }

        // If the module completed we should show next module.
        /* @var Module $nextModule */
        $nextModule = $course->modules()->where('order', '>', ($module->order ?? 0))->first();
        /* @var Lesson $lesson */
        $lesson = $nextModule->lessons->first();

        return WebResponse::redirectWithParameter(
            'hlms.show',
            ['course' => $course->slug, 'lesson' => $lesson->id]
        );
    }

    public function show(Course $course, Lesson $lesson, Request $request)
    {
        $course->load('modules', 'modules.lessons', 'modules.lessons.sections');
        /* @var Subscription $subscription */
        $subscription = Subscription::query()
            ->where('user_id', '=', UserService::userId())
            ->where('course_id', '=', $course->id)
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
        $currentSection = $lesson->sections()
            ->whereNotIn('id', $sections->pluck('id')->toArray())
            ->where('is_active', '=', 1)
            ->orderBy('order')
            ->first();
        if ($currentSection) {
            $sections->push($currentSection);
        }

        // get next section load after completed current section
        $nextSection = $lesson->sections()
            ->whereNotIn('id', $sections->pluck('id')->toArray())
            ->where('is_active', '=', 1)
            ->orderBy('order')
            ->first();

        if ($subscription && $currentSection) {
            UserSection::visited($course, $currentSection, $subscription, $request->ip());
        }

        $logs = UserSection::query()
            ->where('user_id', '=', UserService::userId())
            ->where('course_id', '=', $course->id)
            ->get();

        return WebResponse::view(
            'modules.hlms.course.show',
            compact('course', 'lesson', 'sections', 'nextSection', 'logs')
        );
    }

    public function courseCompleted(Course $course)
    {
        return WebResponse::view('modules.hlms.course.completed', compact('course'));
    }

    public function completedSection(Course $course, Section $section, Request $request)
    {
        /* @var Subscription $subscription */
        $subscription = Subscription::query()
            ->where('user_id', '=', UserService::userId())
            ->where('course_id', '=', $course->id)
            ->first();
        if (!$subscription) {
            return JsonResponse::forbidden('شما به عنوان مدیر وارد شده اید لطفا دوره را برای حساب خود فعال کنید.');
        }
        UserSection::completed($course, $section, $subscription, $request->ip());

        $lesson = $section->lesson;
        $completedSubscriptionIds = $lesson->sections()
            ->where('is_active', '=', 1)
            ->orderBy('order')
            ->whereHas('userSections', function (Builder $query) {
                $query->where('user_id', '=', UserService::userId())
                    ->whereNotNull('completed_at');
            })
            ->pluck('id');

        // get current section to show user
        // It will be null if the lesson is completed
        $currentSection = $lesson->sections()
            ->whereNotIn('id', $completedSubscriptionIds->toArray())
            ->where('is_active', '=', 1)
            ->orderBy('order')
            ->first();

        // when lesson is completed redirect user to next lesson.
        if (!$currentSection) {
            return JsonResponse::success('', ['backUrl' => route('hlms.toShow', ['course' => $course->slug])]);
        }

        UserSection::visited($course, $currentSection, $subscription, $request->ip());

        $nextSection = $lesson->sections()
            ->whereNotIn('id', $completedSubscriptionIds->push($currentSection->getKey())->toArray())
            ->where('is_active', '=', 1)
            ->orderBy('order')
            ->first();

        $html = WebResponse::viewRender(
            'modules.hlms.course.show-partials.section-content',
            ['section' => $currentSection, 'nextSection' => $nextSection, 'course' => $course]
        );

        return JsonResponse::success('', ['html' => $html]);
    }
}
