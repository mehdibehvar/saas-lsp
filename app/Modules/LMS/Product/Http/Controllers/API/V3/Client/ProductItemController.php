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
use App\Modules\LMS\Enrollment\Repositories\EnrollmentRepository;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Http\Requests\V3\Client\ProductItemNavigateRequest;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductItemTransformer;
use App\Modules\LMS\Product\Repositories\ProductItemRepository;
use App\Modules\LMS\Product\Services\ProductItemLockService;
use App\Modules\LMS\Product\Services\ProductItemNavigationService;
use App\Modules\LMS\Product\Services\UserProductService;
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
        if (! $request->product_id) {
            return $this->response->failed('must be send product_id param.');
        }

        $enrollment = $this->enrollmentRepository
            ->where('user_id', Auth::id())
            ->where('entity_id', $request->product_id)
            ->where('entity_type', (new Product())->getMorphClass())
            ->first();

        if (! $enrollment) {
            return $this->response->forbidden();
        }
        $this->transformer->enrollment = $enrollment;

        $this->transformer->productItemLockService = new ProductItemLockService($enrollment);

        $this->repository
            ->pushCriteria(new RequestCriteria($this->transformer, $request))
            ->where('product_id', $request->product_id)
            ->whereNot('published_at', null);

        $collection = $this->repository->paginate($request->get('per_page'));

        return $this->response->success($this->transformer->transformMany($collection)->toArray());
    }

    public function show(int|string $identifier, Request $request, ?string $field = 'id'): JsonResponse
    {
        $model = $this->repository
            ->whereUnique($field, $identifier)
            ->pushCriteria((new RequestCriteria($this->transformer, $request))->offCondition())
            ->firstOrFail();

        $enrollment = $this->enrollmentRepository
            ->where('user_id', Auth::id())
            ->where('entity_id', $model->product_id)
            ->where('entity_type', (new Product())->getMorphClass())
            ->first();

        if (! $enrollment) {
            return $this->response->forbidden('شما به این قسمت دسترسی ندارید');
        }
        $this->transformer->enrollment = $enrollment;

        $productItemLockService = new ProductItemLockService($enrollment);
        $this->transformer->productItemLockService = $productItemLockService;

        $productItemNavigationService = new ProductItemNavigationService($productItemLockService);

        $next = $productItemNavigationService->next($model);
        $prev = $productItemNavigationService->prev($model);

        $this->transformer->pushKeyValue('next_item', $next, $this->transformer);
        $this->transformer->pushKeyValue('prev_item', $prev, $this->transformer);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function navigate(int $id, ProductItemNavigateRequest $request): JsonResponse
    {
        $productItem = $this->repository->findOrFail($id);

        $userProductService = resolve(UserProductService::class);

        $enrollment = $userProductService->getEnrollment($productItem->product, Auth::user());
        if (! $enrollment) {
            $enrollment = $userProductService->getEnrollment($productItem, Auth::user());;
        }

        if (! $enrollment) {
            return $this->response->forbidden('شما به این دوره دسترسی ندارید، ابتدا باید این دوره را بخرید.');
        }

        $data = (new ProductItemNavigationService((new ProductItemLockService($enrollment))))
            ->navigator($enrollment, $productItem, Auth::user(), $request->keys);

        $response = [];
        foreach ($data as $key => $value) {
            $response[$key] = $this->transformer->transformOne($value);
        }

        return $this->response->success($response);
    }
}
