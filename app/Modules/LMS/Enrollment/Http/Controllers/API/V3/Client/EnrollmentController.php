<?php

declare(strict_types=1);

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

namespace App\Modules\LMS\Enrollment\Http\Controllers\API\V3\Client;

use App\Core\User\Repositories\UserRepository;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\LMS\Enrollment\Criterias\UserActiveEnrollmentCriteria;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Events\EnrollmentRegistered;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Enrollment\Http\Requests\V3\Client\EnrollmentAPSRequest;
use App\Modules\LMS\Enrollment\Http\Requests\V3\Client\EnrollmentIndexRequest;
use App\Modules\LMS\Enrollment\Http\Transformers\V3\Client\EnrollmentTransformer;
use App\Modules\LMS\Enrollment\Repositories\EnrollmentRepository;
use App\Modules\LMS\Enrollment\Services\EnrollmentService;
use App\Modules\LMS\Product\Repositories\ProductRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends BaseClientAPIController
{
    public function __construct(EnrollmentRepository $repository, EnrollmentTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }

    public function index(Request $request): JsonResponse
    {
        $request = app(EnrollmentIndexRequest::class);

        $this->repository->withCount('entity.publishedItemsExceptChapterAndHeading')
            ->pushCriteria(resolve(UserActiveEnrollmentCriteria::class, [
                'userId' => Auth::user()->id,
            ]))->where('entity_type', $request->type)
        ;

        return parent::index($request);
    }

    public function show(int $id, Request $request): JsonResponse
    {
        $this->repository->withCount('entity.publishedItemsExceptChapterAndHeading')
            ->pushCriteria(resolve(UserActiveEnrollmentCriteria::class, [
                'userId' => Auth::user()->id,
            ]))
        ;

        return parent::show($id, $request);
    }

    public function aps(EnrollmentAPSRequest $request): JsonResponse
    {
        $user = resolve(UserRepository::class)->where('national_code', $request->national_code)->first();

        if (! $user) {
            return $this->response->success([
                'message' => "<span>
 با تشکر از شما $request->full_name عزیز
نام شما برای ثبت نام در این مرحله معرفی نشده است.<br>
برای اطلاعات بیشتر می توانید از طریق مدرسه خود پیگیری نمایید.</span>",
                'success' => false,
                'show_button' => false,
            ]);
        }

        $enrollment = resolve(EnrollmentRepository::class)->where('user_id', $user->id)->first();
        if ($enrollment) {
            return $this->response->success([
                'message' => "<span>
شما در یک دوره ثبت نام نموده‌اید، امکان ثبت دوره دیگری را ندارید.<br>
 برای اطلاعات بیشتر می توانید از طریق مدرسه خود پیگیری نمایید.</span>",
                'success' => false,
                'show_button' => true,
            ]);
        }

        try {
            $product = resolve(ProductRepository::class)->find($request->product_id);
            $enrollmentService = new EnrollmentService($product, $user, EnrollmentType::Product);
            $enrollmentService->setPayAmount(0);
            $enrollmentService->setPayload('aps', true);
            $enrollmentService->setDescription('ثبت نام aps');
            $enrollment = $enrollmentService->save();

            event(new EnrollmentRegistered(
                Enrollment::find($enrollment->id),
                $user,
                $request->ip()
            ));
        } catch (EnrollmentApplicationException $exception) {
            return $this->response->success([
                'message' => $exception->getMessage(),
                'success' => false,
                'show_button' => false,
            ]);
        }

        if (! $user->display_name || ! $user->real_name) {
            $column = ! $user->real_name ? 'real_name' : 'display_name';
            resolve(UserRepository::class)->update([$column => $request->full_name], $user->id);
        }

        return $this->response->success([
            'message' => "<span> با تشکر از شما $request->full_name عزیز<br>ثبت نام شما در دوره درخواستی انجام شد، <span class='fw-800'>نام کاربری</span> و <span class='fw-800'>رمز عبور</span> شما <span class='fw-800'>کد ملی</span> شماست.
می توانید همین حالا وارد سایت شوید و دوره خود را شروع کنید.</span>",
            'success' => true,
            'show_button' => true
        ]);
    }
}
