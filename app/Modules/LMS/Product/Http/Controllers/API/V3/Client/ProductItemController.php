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

use App\Core\User\Facades\UserService;
use App\Criteria\RequestCriteria;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\LMS\Enrollment\Repositories\EnrollmentRepository;
use App\Modules\LMS\Product\Criterias\WithReviewsCountSeparateCriteria;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductItemTransformer;
use App\Modules\LMS\Product\Repositories\ProductItemRepository;
use App\Modules\LMS\Product\Services\ProductItemLockService;
use App\Modules\LMS\Product\Services\ProductItemNavigationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductItemController extends BaseClientAPIController
{
    public function __construct(
        ProductItemRepository $repository,
        ProductItemTransformer $transformer,
        private EnrollmentRepository $enrollmentRepository
    ) {
        parent::__construct($repository, $transformer);
    }

    public function index(Request $request): JsonResponse
    {
        if (! $request->product_id) {
            return $this->response->failed('must be send product_id param.');
        }

        $enrollment = $this->enrollmentRepository
            ->where('user_id', UserService::userId())
            ->where('entity_id', $request->product_id)
            ->where('entity_type', (new Product())->getMorphClass())
            ->first();

        if ($enrollment) {
            $this->transformer->productItemLockService = new ProductItemLockService($enrollment);
        }

        $this->repository->where('product_id', $request->product_id)
            ->whereNot('published_at', null);

        return parent::index($request);
    }

    public function show(int $id, Request $request): JsonResponse
    {
        $this->repository->pushCriteria(new RequestCriteria($this->transformer, $request))
            ->pushCriteria(resolve(WithReviewsCountSeparateCriteria::class));

        $model = $this->repository->find($id);

        $enrollment = $this->enrollmentRepository
            ->where('user_id', UserService::userId())
            ->where('entity_id', $model->product_id)
            ->where('entity_type', (new Product())->getMorphClass())
            ->first();

        $productItemLockService = null;
        if ($enrollment) {
            $productItemLockService = new ProductItemLockService($enrollment);
            $this->transformer->productItemLockService = $productItemLockService;
        }

        $productItemNavigationService = new ProductItemNavigationService($productItemLockService);

        $nextItem = $productItemNavigationService->nextCourse($model);
        $prevItem = $productItemNavigationService->prevCourse($model);

        $this->transformer->pushKeyValue('next_item', $nextItem, $this->transformer);
        $this->transformer->pushKeyValue('prev_item', $prevItem, $this->transformer);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }
}
