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

namespace App\Modules\LMS\Enrollment\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Certification;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Http\Filters\EnrollmentFilter;
use App\Modules\LMS\Enrollment\Validators\AddCertificationValidator;
use App\Modules\LMS\Enrollment\Validators\TransferEnrollmentValidator;
use App\Modules\LMS\Enrollment\Validators\UpdateActivationEnrollmentValidator;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Services\UserProductService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class EnrollmentController extends Controller
{
    public function __construct(
        private UserProductService $userProductService
    ) {
    }

    public function list(Request $request)
    {
        $enrollments = (new EnrollmentFilter())
            ->with([
                'user.enrollments.entity' => fn ($query) => $query->withTrashed(),
                'entity' => fn ($query) => $query->withTrashed(),
            ])
            ->search($request->get('s'))
            ->product($request->get('product'))
            ->where('entity_type', '=', 'lms_products')
            ->progressPercent((int)$request->get('min_progress'))
            ->orderByDesc('id')
            ->paginate(config('pagination.default_per_page'));

        $products = Product::query()
            ->select(['id', 'title'])
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->title,
                ];
            })
            ->values()
            ->toArray();

        $enrollmentTypes = EnrollmentType::persianList();

        return WebResponse::view(
            'modules.lms.enrollment.list',
            compact('enrollments', 'products', 'enrollmentTypes')
        );
    }

    public function updateActivation(Request $request, Enrollment $enrollment)
    {
        $validator = UpdateActivationEnrollmentValidator::validateOrFail($request->all());

        $validator->get('is_active')
            ? $enrollment->activate()->save()
            : $enrollment->deactivate($validator->get('inactivation_description'))->save();

        return JsonResponse::success('بروزرسانی انجام شد');
    }

    public function transferEnrollment(Request $request, Enrollment $enrollment)
    {
        $validator = TransferEnrollmentValidator::validateOrFail($request->all());
        if (null !== $enrollment->refunded_at) {
            return JsonResponse::forbidden('دانشجو از این دوره انصراف داده است.');
        }

        $newUser = User::findByEmail($validator->get('email'));
        if ($this->userProductService->getEnrollment($enrollment->entity, $newUser)) {
            return JsonResponse::forbidden(
                sprintf('%s قبلا در دوره %s ثبت نام شده است.', $newUser->real_name, $enrollment->entity->title)
            );
        }

        Enrollment::query()
            ->where('id', $enrollment->id)
            ->update([
                'user_id' => $newUser->id,
            ]);
        // TODO: Invoice
        //        $updatedInvoice = Invoice::where('enrollment_id', $enrollment->id)->update(['user_id' => $newUser->id]);

        return JsonResponse::success(
            sprintf('به %s انتقال یافت', $newUser->real_name)
        );
    }

    public function toggleActive(Request $request, Enrollment $enrollment)
    {
        $enrollment->toggleActive()->save();

        return JsonResponse::success('ذخیره شد');
    }

    public function addCertificate(Request $request)
    {
        $validator = AddCertificationValidator::validateOrFail($request->all());

        $hash = Str::random(10);
        $product = Product::query()
            ->find($validator->get('product_id'));

        Certification::query()->create([
            'user_id' => $validator->get('user_id'),
            'username' => $validator->get('fullname'),
            'course_name' => $product->title ?? '',
            'grade' => 'B',
            'hash' => $hash,
            'exported_at' => $validator->get('exported_at'),
            'description' => '',
        ]);

        $link = client_url("crt?h={$hash}");
        //        $user = User::query()
        //            ->find($validator->get('user_id'));

        return JsonResponse::success(sprintf('آدرس گواهی صادر شده: %s', $link));
    }

    public function emergencyRefund(Request $request, Enrollment $enrollment)
    {
        if (null !== $enrollment->refunded_at) {
            return JsonResponse::unprocessableEntity('ثبت نام از پیش ثبت انصراف شده است');
        }

        $enrollment->refund(Carbon::now())->save();

        return JsonResponse::success('انصراف ثبت شد');
    }
}
