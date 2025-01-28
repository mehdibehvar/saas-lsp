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

namespace App\Modules\SalesFlow\Cart\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\SalesFlow\Cart\Http\Requests\V3\Client\CartStoreRequest;
use App\Modules\SalesFlow\Cart\Http\Requests\V3\Client\CartUpdateRequest;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CartTransformer;
use App\Modules\SalesFlow\Cart\Repositories\CartRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CartController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(CartRepository::class), resolve(CartTransformer::class));
    }

    public function index(Request $request): JsonResponse
    {
        $this->repository->where('user_id', Auth::user()->id);

        return parent::index(request: $request);
    }

    public function show(int|string $identifier, Request $request, ?string $field = 'id'): JsonResponse
    {
        try {
            $unHashed = $this->repository->decodeHashId($field, $identifier);
            if ($identifier === $unHashed) {
                return $this->response->notFound();
            }
        } catch (\Throwable $exception) {
            Log::error($exception->getMessage(), compact('exception'));

            return $this->response->notFound();
        }

        return parent::show(
            identifier: $identifier,
            request: $request,
            field: $field
        );
    }

    public function store(CartStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, CartUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $id): JsonResponse
    {
        $this->repository->delete($id);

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
