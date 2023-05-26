<?php

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Quiz;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Lesson;
use App\Modules\HLMS\Entities\Section;
use App\Modules\HLMS\Entities\Subscription;
use App\Modules\HLMS\Entities\UserSection;
use Illuminate\Http\Request;

class ShowCourseController
{
    public function show(Course $course, Lesson $lesson, Request $request)
    {
        $lesson->load(['sections', 'sections.quizzes']);

        /* @var Section $currentSection*/
        $currentSection = $lesson->sections->first();
        $quiz = Quiz::query()->where('entity_type', '=', 'Section')
            ->where('entity_id', '=', $currentSection->id)->first();

        /* @var Subscription $subscription*/
        $subscription = Subscription::query()
            ->where('user_id', '=', UserService::userId())
            ->where('course_id', '=', $course->id)
            ->first();
        if ($subscription) {
            UserSection::userVisited($course, $currentSection, $subscription, $request->ip());
        }

        return WebResponse::view(
            'modules.hlms.course.show',
            compact('course', 'lesson', 'currentSection', 'quiz')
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
            ->firstOrCreate([
                'user_id' => $subscription->user_id,
                'subscription_id' => $subscription->id,
                'section_id' => $section->id,
                'course_id' => $course->id,
            ], [
                'ip' => $request->ip(),
                'completed_at' => now(),
            ]);

        return JsonResponse::success('شما به سکشن بعد منتقل می شوید.');
    }
}
