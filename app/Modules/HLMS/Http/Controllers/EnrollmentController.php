<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Http\Filters\EnrollmentFilter;
use App\Modules\HLMS\Validators\EnrollmentValidator;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Utilities\EnrollmentHashGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class EnrollmentController
{
    public function list(Request $request)
    {
        $subscriptions = (new EnrollmentFilter())
            ->search($request->get('s'))
            ->course($request->get('course'))
            ->latest()
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        $courses = Course::getForSelect();

        return WebResponse::view(
            'modules.hlms.subscription.list',
            compact('subscriptions', 'courses')
        );
    }

    public function getForSelect(Request $request)
    {
        $searchKey           = $request->get('s');
        $subscriptionUsersId = Enrollment::query()
            ->where('entity_type', '=', 'hlms_courses')
            ->pluck('user_id')->toArray()
        ;
        $users = User::query()
            ->whereIn('id', $subscriptionUsersId)
            ->search($searchKey)
            ->get(['id', 'email', 'display_name'])
        ;

        return JsonResponse::success('', ['data' => $users]);
    }

    public function createOrUpdate(Request $request, Enrollment $enrollment)
    {
        $validator = EnrollmentValidator::validateOrFail($request->all());
        $data      = $validator->only([
            'created_by', 'user_id', 'course_id', 'expiration_date',
            'pay_amount', 'payload', 'is_active',
        ]);

        $enrollment->created_by              = UserService::userId();
        $enrollment->type                    = EnrollmentType::HlmsCourse;
        $enrollment->pay_amount              = $data['pay_amount'];
        $enrollment->user_id                 = $data['user_id'];
        $enrollment->entity_type             = 'hlms_courses';
        $enrollment->entity_id               = $data['course_id'];
        $enrollment->access_percent          = 100;
        $enrollment->is_active               = isset($data['is_active']);
        $enrollment->hash                    = EnrollmentHashGenerator::generate();
        $enrollment->support_expiration_date = Carbon::now()->addYear();
        $enrollment->expiration_date         = $data['expiration_date'];
        $enrollment->save();

        return JsonResponse::success('کاربر مورد نظر به لیست دانش پذیران این دوره اضافه شد.');
    }

    public function delete(Enrollment $enrollment)
    {
        $enrollment->delete();

        return JsonResponse::success('اشتراک مورد نظر با موفقیت حذف شد.');
    }
}
