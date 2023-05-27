<?php

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Answer;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Lesson;
use App\Modules\HLMS\Entities\Section;
use App\Modules\HLMS\Entities\Subscription;
use App\Modules\HLMS\Entities\UserSection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ShowCourseController
{
    public function toShow(Course $course)
    {
        $last = UserSection::query()
            ->where('user_id', '=', UserService::userId())
            ->where('course_id', '=', $course->id)
            ->orderByDesc('id')
            ->first();
        if (!$last || !$last->answer_id) {
            $lesson = $course->lessons()->first();
        }else {
            $lesson = Answer::query()->find($last->answer_id);
        }

        return WebResponse::redirect(route('hlms.show', ['course' => $course->id, 'lesson' => $lesson->id]));
    }

    public function show(Course $course, Lesson $lesson, Request $request)
    {
        /* @var Subscription $subscription*/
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
        $currentSection = $lesson->sections()
            ->whereNotIn('id', $sections->pluck('id')->toArray())
            ->where('is_active', '=', 1)
            ->orderBy('order')
            ->first();
        $sections->push($currentSection);

        // get next section load after completed current section
        $nextSection = $lesson->sections()
            ->whereNotIn('id', $sections->pluck('id')->toArray())
            ->where('is_active', '=', 1)
            ->orderBy('order')
            ->first();

        if ($subscription) {
            UserSection::visited($course, $currentSection, $subscription, $request->ip());
        }

        return WebResponse::view(
            'modules.hlms.course.show',
            compact('course', 'lesson', 'sections', 'nextSection')
        );
    }

    public function completedSection(Course $course, Section $section, Request $request)
    {
        /* @var Subscription $subscription*/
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

        $currentSection = $lesson->sections()
            ->whereNotIn('id', $completedSubscriptionIds->toArray())
            ->where('is_active', '=', 1)
            ->orderBy('order')
            ->first();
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
