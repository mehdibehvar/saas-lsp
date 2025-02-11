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
use App\Modules\LMS\Product\Http\Requests\V3\Admin\ProductStoreRequest;
use App\Modules\LMS\Product\Http\Requests\V3\Admin\ProductUpdateRequest;
use App\Modules\LMS\Product\Http\Transformers\V3\Admin\ProductTransformer;
use App\Modules\LMS\Product\Repositories\ProductRepository;
use Illuminate\Http\JsonResponse;

class ProductController extends BaseAdminAPIController
{
    public function __construct(
        ProductRepository $repository,
        ProductTransformer $transformer,
    ) {
        parent::__construct($repository, $transformer);
    }

    public function store(ProductStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, ProductUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $id): JsonResponse
    {
        $this->repository->delete($id);

        return $this->response->success();
    }
}
