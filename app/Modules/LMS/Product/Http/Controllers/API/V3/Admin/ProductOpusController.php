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

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\LMS\Product\Entities\ProductOpus;
use App\Modules\LMS\Product\Http\Requests\V3\Admin\ProductOpusUpdateRequest;
use App\Modules\LMS\Product\Http\Transformers\V3\Admin\ProductOpusTransform;
use App\Modules\LMS\Product\Repositories\ProductOpusRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductOpusController extends BaseClientAPIController
{
    public function __construct(
        ProductOpusRepository $repository,
        ProductOpusTransform $transformer,
    ) {
        parent::__construct($repository, $transformer);
    }

    public function update(int $id, ProductOpusUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function toggleFeatured(Request $request, $id)
    {
        $model = $this->repository->find($id);
        $model->update([
            'is_featured' => !$model->is_featured,
        ]);

        return $this->response->success();
    }
}
