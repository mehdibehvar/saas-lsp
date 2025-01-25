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

namespace App\Modules\LMS\Product\Http\Controllers\API\V3\Client;

use App\Criteria\RequestCriteria;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\LMS\Enrollment\Enums\EnrollmentLogType;
use App\Modules\LMS\Enrollment\Http\Transformers\V3\Client\EnrollmentTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductItemTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductTransformer;
use App\Modules\LMS\Product\Repositories\ProductRepository;
use App\Modules\LMS\Product\Services\ProductItemLockService;
use App\Modules\LMS\Product\Services\ProductItemNavigationService;
use App\Modules\Marketing\Campaign\Services\CampaignService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class ProductController extends BaseClientAPIController
{
    public function __construct(
        ProductRepository $repository,
        ProductTransformer $transformer,
    ) {
        parent::__construct($repository, $transformer);
    }

    public function index(Request $request): JsonResponse
    {
        $this->repository->pushCriteria(new RequestCriteria($this->transformer, $request));

        $collection = $this->repository->paginate($request->get('per_page'));

        $collection = CampaignService::lazyLoadCampaign($collection);

        return $this->response->success($this->transformer->transformMany($collection)->toArray());
    }

    public function show(int|string $identifier, Request $request, ?string $field = 'slug'): JsonResponse
    {
        $model = $this->repository
            ->whereUnique($field, $identifier)
            ->pushCriteria((new RequestCriteria($this->transformer, $request))->offCondition())
            ->with(['currentUserEnrollment'])
            ->firstOrFail();

        if ($model->custom_landing) {
            return $this->response->clientRedirectTo($model->custom_landing, Response::HTTP_MOVED_PERMANENTLY);
        }
        if (
            $request->get('check_dont_list', true) &&
            $model->dont_list &&
            (! Auth::check() || ! Auth::user()->hasPosition('employee'))
        ) {
            return $this->response->notFound('این دوره یافت نشد.');
        }

        if ($model->relationLoaded('currentUserEnrollment') && $model->currentUserEnrollment) {
            $enrollment = $model->currentUserEnrollment;
            $type = EnrollmentLogType::Completed;
            if ($enrollment->progress_percent === 100) {
                $type = EnrollmentLogType::Visited;
            }

            $productItemLockService = new ProductItemLockService($enrollment);

            $chapterService = (new ProductItemNavigationService($productItemLockService));
            $course = $chapterService->resumeCourse($enrollment, Auth::user(), $type);

            $productItemTransformer = resolve(ProductItemTransformer::class, compact('request'));
            $enrollmentTransformer = resolve(EnrollmentTransformer::class, compact('request'));
            $productItemTransformer->productItemLockService = $productItemLockService;
            $this->transformer->pushKeyValue('resume_item', $course, $productItemTransformer);
            $this->transformer->pushKeyValue('enrollment', $enrollment, $enrollmentTransformer);
        }

        $model = CampaignService::lazyLoadCampaign(new Collection([$model]))->first();

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }
}
