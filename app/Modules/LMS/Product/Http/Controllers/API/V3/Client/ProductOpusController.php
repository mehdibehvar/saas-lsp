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

use App\Core\Attachment\Entities\Attachment;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\LMS\Product\Http\Requests\V3\Client\ProductOpusStoreRequest;
use App\Modules\LMS\Product\Http\Requests\V3\Client\ProductOpusUpdateRequest;
use App\Modules\LMS\Product\Http\Transformers\V3\Admin\ProductOpusTransform;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductItemTransformer;
use App\Modules\LMS\Product\Repositories\ProductOpusRepository;
use App\Modules\Shop\Criteria\Order\AuthUserOrderCriteria;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductOpusController extends BaseClientAPIController
{
    public function __construct(
        ProductOpusRepository  $repository,
        ProductOpusTransform $transformer,
    )
    {
        parent::__construct($repository, $transformer);
    }

    public function index(Request $request): JsonResponse
    {
        //$this->repository->where('user_id', auth()->id());

        return parent::index($request);
    }

    public function store(ProductOpusStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($this->extracted($request));
        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, ProductOpusUpdateRequest $request): JsonResponse
    {
        $this->repository->where('user_id', auth()->id());

        $model = $this->repository->update($this->extracted($request), $id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $id): JsonResponse
    {
        $this->repository->where('user_id', auth()->id());
        $this->repository->delete($id);

        return $this->response->success();
    }

    private function extracted($request): array
    {
        $data = $request->except(['media_file', 'source_file']);
        $data['user_id'] = auth()->id();

        if ($request->filled('media_file')) {
            $fileData = json_decode($request->get('media_file') ?? "", true);
            $attachment = Attachment::createOrUpdate($fileData, $data['title']);
            if ($attachment instanceof Attachment) {
                $data['media_file_id'] = $attachment->id;
            }
        }

        if ($request->filled('source_file')) {
            $fileData = json_decode($request->get('source_file') ?? "", true);
            $attachment = Attachment::createOrUpdate($fileData, $data['title']);
            if ($attachment instanceof Attachment) {
                $data['source_file_id'] = $attachment->id;
            }
        }
        return $data;
    }
}
