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

namespace App\Modules\LMS\Enrollment\Http\Controllers\API\V3\Client;

use App\Core\User\Repositories\UserRepository;
use App\Criteria\RequestCriteria;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\LMS\Enrollment\Criterias\UserActiveEnrollmentCriteria;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentException;
use App\Modules\LMS\Enrollment\Http\Requests\V3\Client\EnrollmentAPSRequest;
use App\Modules\LMS\Enrollment\Http\Transformers\V3\Client\EnrollmentTransformer;
use App\Modules\LMS\Enrollment\Repositories\EnrollmentRepository;
use App\Modules\LMS\Enrollment\Services\EnrollmentService;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductItemTransformer;
use App\Modules\LMS\Product\Repositories\ProductRepository;
use App\Modules\LMS\Product\Services\ProductItemLockService;
use App\Modules\LMS\Product\Services\ProductItemNavigationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends BaseClientAPIController
{
    public function __construct(EnrollmentRepository $repository, EnrollmentTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }

    public function index(Request $request): JsonResponse
    {
        $this->repository
            ->has('entity')
            ->pushCriteria(resolve(UserActiveEnrollmentCriteria::class, [
                'userId' => Auth::id(),
            ]));

        return parent::index($request);
    }

    public function show(int|string $identifier, Request $request, ?string $field = 'id'): JsonResponse
    {
        $model = $this->repository
            ->whereUnique($field, $identifier)
            ->has('entity')
            ->pushCriteria((new RequestCriteria($this->transformer, $request))->offCondition())
            ->pushCriteria(resolve(UserActiveEnrollmentCriteria::class, [
                'userId' => Auth::id(),
            ]))
            ->firstOrFail();

        $productItemTransformer = new ProductItemTransformer($request);
        $productItemLockService = new ProductItemLockService($model);
        $productItemTransformer->productItemLockService = $productItemLockService;

        if ($model->entity_type === (new Product())->getMorphClass()) {
            $productItemNavigationService = new ProductItemNavigationService($productItemLockService);
            $resume = $productItemNavigationService->resumeCourse($model, Auth::user());

            $this->transformer->pushKeyValue('resume_item', $resume, $productItemTransformer);
        }

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function aps(EnrollmentAPSRequest $request): JsonResponse
    {
        $user = resolve(UserRepository::class)->where('national_code', $request->national_code)->first();

        if (!$user) {
            return $this->response->success([
                'message' => "<span>
 با تشکر از شما {$request->full_name} عزیز
نام شما برای ثبت نام در این مرحله معرفی نشده است.<br>
برای اطلاعات بیشتر می توانید از طریق مدرسه خود پیگیری نمایید.</span>",
                'success'     => false,
                'show_button' => false,
            ]);
        }

        $enrollment = resolve(EnrollmentRepository::class)->where('user_id', $user->id)->first();
        if ($enrollment) {
            return $this->response->success([
                'message' => '<span>
شما در یک دوره ثبت نام نموده‌اید، امکان ثبت دوره دیگری را ندارید.<br>
 برای اطلاعات بیشتر می توانید از طریق مدرسه خود پیگیری نمایید.</span>',
                'success'     => false,
                'show_button' => true,
            ]);
        }

        try {
            $product = resolve(ProductRepository::class)
                ->find($request->product_id)
            ;
            $enrollmentService = new EnrollmentService(
                $product,
                $user,
                EnrollmentType::Product
            );
            $enrollmentService
                ->withoutDispatchedEvent()
                ->setPayAmount(0)
                ->setPayload('aps', true)
                ->setDescription('ثبت نام aps')
                ->save()
            ;
        } catch (EnrollmentException $exception) {
            return $this->response->success([
                'message'     => $exception->getMessage(),
                'success'     => false,
                'show_button' => false,
            ]);
        }

        if (!$user->display_name || !$user->real_name) {
            $column = !$user->real_name ? 'real_name' : 'display_name';
            resolve(UserRepository::class)->update([
                $column => $request->full_name,
            ], $user->id);
        }

        return $this->response->success([
            'message' => "<span> با تشکر از شما {$request->full_name} عزیز<br>ثبت نام شما در دوره درخواستی انجام شد، <span class='fw-800'>نام کاربری</span> و <span class='fw-800'>رمز عبور</span> شما <span class='fw-800'>کد ملی</span> شماست.
می توانید همین حالا وارد سایت شوید و دوره خود را شروع کنید.</span>",
            'success'     => true,
            'show_button' => true,
        ]);
    }
}
