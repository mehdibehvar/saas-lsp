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

namespace App\Modules\LMS\Product\Http\Controllers\API\V3\Client;

use App\Criteria\RequestCriteria;
use App\Criteria\WhereCriteria;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\LMS\Enrollment\Repositories\EnrollmentRepository;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductItemTransformer;
use App\Modules\LMS\Product\Repositories\ProductItemRepository;
use App\Modules\LMS\Product\Services\ProductItemLockService;
use App\Modules\LMS\Product\Services\ProductItemNavigationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        if (!$request->product_id) {
            return $this->response->failed('must be send product_id param.');
        }

        $enrollment = $this->enrollmentRepository
            ->pushCriteria(resolve(WhereCriteria::class, [
                'column' => 'user_id',
                'value'  => Auth::id(),
            ]))
            ->pushCriteria(resolve(WhereCriteria::class, [
                'column' => 'entity_id',
                'value'  => $request->product_id,
            ]))
            ->pushCriteria(resolve(WhereCriteria::class, [
                'column' => 'entity_type',
                'value'  => 'lms_products',
            ]))
            ->first()
        ;

        if ($enrollment) {
            $this->transformer->productItemLockService = new ProductItemLockService($enrollment);
        }

        return parent::index($request);
    }

    public function show(int $id, Request $request): JsonResponse
    {
        $this->repository->pushCriteria(new RequestCriteria($this->transformer, $request));

        $model = $this->repository->find($id);

        $nextItem = (new ProductItemNavigationService())->nextCourse($model);
        $prevItem = (new ProductItemNavigationService())->prevCourse($model);

        $enrollment = $this->enrollmentRepository
            ->pushCriteria(resolve(WhereCriteria::class, [
                'column' => 'user_id',
                'value'  => Auth::id(),
            ]))
            ->pushCriteria(resolve(WhereCriteria::class, [
                'column' => 'entity_id',
                'value'  => $model->product_id,
            ]))
            ->pushCriteria(resolve(WhereCriteria::class, [
                'column' => 'entity_type',
                'value'  => 'lms_products',
            ]))
            ->first()
        ;

        if ($enrollment) {
            $this->transformer->productItemLockService = new ProductItemLockService($enrollment);
        }

        $this->transformer->pushKeyValue('next_item', $nextItem, $this->transformer);
        $this->transformer->pushKeyValue('prev_item', $prevItem, $this->transformer);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }
}
