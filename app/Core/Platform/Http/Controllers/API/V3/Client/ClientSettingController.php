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

namespace App\Core\Platform\Http\Controllers\API\V3\Client;

use App\Core\Platform\Http\Requests\V3\Client\ClientSettingStoreRequest;
use App\Core\Platform\Http\Requests\V3\Client\ClientSettingUpdateRequest;
use App\Core\Platform\Http\Transformers\V3\Client\ClientSettingTransformer;
use App\Core\Platform\Repositories\ClientSettingRepository;
use App\Core\Platform\Services\ClientSettingFinder;
use App\Http\Controllers\BaseAdminAPIController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Prettus\Repository\Exceptions\RepositoryException;
use Prettus\Validator\Exceptions\ValidatorException;

class ClientSettingController extends BaseAdminAPIController
{
    public function __construct(
        public ClientSettingFinder $clientSettingFinder
    ) {
        parent::__construct(
            resolve(name: ClientSettingRepository::class),
            resolve(name: ClientSettingTransformer::class)
        );
    }

    public function show(int|string $identifier, Request $request, ?string $field = 'key'): JsonResponse
    {
        $clientSetting = $this->clientSettingFinder->find($identifier);

        return parent::show((string) $clientSetting->id, $request);
    }

    /**
     * @throws RepositoryException
     * @throws ValidatorException
     */
    public function store(ClientSettingStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    /**
     * @throws RepositoryException
     * @throws ValidatorException
     */
    public function update(string $identifier, ClientSettingUpdateRequest $request): JsonResponse
    {
        $clientSetting = $this->clientSettingFinder->find($identifier);

        $model = $this->repository->update($request->validated(), $clientSetting->id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(string $identifier): JsonResponse
    {
        $clientSetting = $this->clientSettingFinder->find($identifier);

        $this->repository->delete($clientSetting->id);

        return $this->response->success();
    }
}
