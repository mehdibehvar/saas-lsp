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

namespace App\Modules\LMS\Product\Http\Controllers\API\V3\Admin;

use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\LMS\Product\Exceptions\Business\ProductItemApplicationException;
use App\Modules\LMS\Product\Http\Requests\V3\Admin\ProductItemImportChapterRequest;
use App\Modules\LMS\Product\Http\Requests\V3\Admin\ProductItemSortRequest;
use App\Modules\LMS\Product\Http\Requests\V3\Admin\ProductItemStoreRequest;
use App\Modules\LMS\Product\Http\Requests\V3\Admin\ProductItemUpdateRequest;
use App\Modules\LMS\Product\Http\Transformers\V3\Admin\ProductItemTransformer;
use App\Modules\LMS\Product\Repositories\ProductItemRepository;
use App\Modules\LMS\Product\Repositories\ProductRepository;
use App\Modules\LMS\Product\Services\ProductChapterImporter;
use App\Modules\LMS\Product\Services\ProductItemSortService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ProductItemController extends BaseAdminAPIController
{
    public function __construct(
        ProductItemRepository $repository,
        ProductItemTransformer $transformer,
        private ProductRepository $productRepository
    ) {
        parent::__construct($repository, $transformer);
    }

    public function store(ProductItemStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create(
            $request->validated() + [
                'creator_id' => Auth::id(),
            ]
        );

        resolve(ProductItemSortService::class)->sort($model->product);

        $model->refresh();

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, ProductItemUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $id): JsonResponse
    {
        $model = $this->repository->findOrFail($id);

        if ($model->is_published) {
            throw ProductItemApplicationException::canNotDeletePublishedItem();
        }

        $this->repository->newQuery()->delete($id);

        resolve(ProductItemSortService::class)->sort($model->product);

        return $this->response->success([], "{$model->title} با موفقیت حذف شد.");
    }

    public function sort(ProductItemSortRequest $request): JsonResponse
    {
        $model = $this->productRepository->findOrFail($request->product_id);

        resolve(ProductItemSortService::class)->sort($model, $request->items);

        return $this->response->success([], 'مرتب سازی انجام شد.');
    }

    public function importChapter(ProductItemImportChapterRequest $request): JsonResponse
    {
        $model = $this->productRepository->findOrFail($request->product_id);

        $newChapterIds = resolve(ProductChapterImporter::class)->handle($model, $request->chapters);

        $newChapters = $this->repository
            ->whereIn('id', $newChapterIds)
            ->with(['items' => static fn ($query) => $query->withCount('media')])
            ->get();

        return $this->response->success(
            $this->transformer->setDefaultIncludes(['items'])->transformMany($newChapters)->toArray(),
            'سرفصل‌ها با موفقیت اضافه شد.'
        );
    }
}
