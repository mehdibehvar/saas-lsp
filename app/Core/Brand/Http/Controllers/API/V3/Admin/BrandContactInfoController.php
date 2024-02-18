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

namespace App\Core\Brand\Http\Controllers\API\V3\Admin;

use App\Core\Brand\Http\Requests\V3\Admin\BrandContactInfoStoreRequest;
use App\Core\Brand\Http\Requests\V3\Admin\BrandContactInfoUpdateRequest;
use App\Core\Brand\Http\Transformers\V3\Admin\BrandContactInfoTransformer;
use App\Core\Brand\Repositories\BrandContactInfoRepository;
use App\Http\Controllers\BaseAdminAPIController;
use Illuminate\Http\JsonResponse;

class BrandContactInfoController extends BaseAdminAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(BrandContactInfoRepository::class), resolve(BrandContactInfoTransformer::class));
    }

    /* // in base controller we have index method
       // If you want to overwrite index method un-comment it:
    public function index(Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::index($request);
    }
    */

    /* // in base controller we have keyValList method
       // If you want to overwrite keyValList method un-comment it:
    public function keyValList(string $field, Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::keyValList($field, $request);
    }
    */

    /* // in base controller we have show method
       // If you want to overwrite show method un-comment it:
    public function show(int $id, Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::show($id, $request);
    }
    */

    public function store(BrandContactInfoStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $contactInfoId, BrandContactInfoUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $contactInfoId);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $contactInfoId): JsonResponse
    {
        $this->repository->delete($contactInfoId);

        return $this->response->success();
    }

    /* // in base controller we have signal method
       // If you want to overwrite signal method un-comment it:
    public function signal(int $id, string $type): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::signal($id, $type);
    }
    */
}
