<?php

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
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

        if ($sections->isEmpty()) {
            $sections = collect([$lesson->sections()
                ->where('is_active', '=', 1)
                ->orderBy('order')
                ->first()]);
        }

        if ($subscription) {
            UserSection::userVisited($course, $sections->last(), $subscription, $request->ip());
        }

        return WebResponse::view(
            'modules.hlms.course.show',
            compact('course', 'lesson', 'sections')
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
        UserSection::query()
            ->updateOrCreate([
                'user_id' => $subscription->user_id,
                'subscription_id' => $subscription->id,
                'section_id' => $section->id,
                'course_id' => $course->id,
            ], [
                'ip' => $request->ip(),
                'completed_at' => now(),
            ]);

        $lesson = $section->lesson;
        $completedSubscriptionIds = UserSection::query()
            ->where('user_id', '=', $subscription->user_id)
            ->where('subscription_id', '=', $subscription->id)
            ->pluck('section_id')
            ->toArray();
        $currentSection = $lesson->sections()
            ->whereNotIn('id', $completedSubscriptionIds)
            ->where('is_active', '=', 1)
            ->orderBy('order')
            ->first();
        $html = WebResponse::viewRender(
            'modules.hlms.course.show-partials.section-content',
            ['section' => $currentSection]
        );

        return JsonResponse::success('شما به سکشن بعد منتقل می شوید.', ['html' => $html]);
    }
}
