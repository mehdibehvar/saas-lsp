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

namespace App\Modules\Portfolio\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\Portfolio\Http\Requests\V3\Client\PortfolioStoreRequest;
use App\Modules\Portfolio\Http\Requests\V3\Client\PortfolioUpdateRequest;
use App\Modules\Portfolio\Http\Transformers\V3\Client\PortfolioTransformer;
use App\Modules\Portfolio\Repositories\PortfolioRepository;
use Illuminate\Http\JsonResponse;

class PortfolioController extends BaseClientAPIController
{
    public function __construct(
        private PortfolioRepository $portfolioRepository,
        private PortfolioTransformer $portfolioTransformer
    ) {
        parent::__construct($this->portfolioRepository, $this->portfolioTransformer);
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

    public function store(PortfolioStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $portfolioId, PortfolioUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $portfolioId);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $portfolioId): JsonResponse
    {
        $this->repository->delete($portfolioId);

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
