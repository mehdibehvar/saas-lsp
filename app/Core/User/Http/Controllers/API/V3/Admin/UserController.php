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

namespace App\Core\User\Http\Controllers\API\V3\Admin;

use App\Core\User\Http\Requests\API\V3\Admin\UserStoreRequest;
use App\Core\User\Http\Requests\API\V3\Admin\UserUpdateRequest;
use App\Core\User\Http\Transformers\V3\Admin\UserTransformer;
use App\Core\User\Repositories\UserRepository;
use App\Criteria\HasModulePermissionCriteria;
use App\Http\Controllers\BaseAdminAPIController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Prettus\Repository\Exceptions\RepositoryException;

class UserController extends BaseAdminAPIController
{
    public function __construct()
    {
        parent::__construct(
            resolve(UserRepository::class),
            resolve(UserTransformer::class)
        );
    }


    /**
     * @throws RepositoryException
     */
    public function index(Request $request): JsonResponse
    {
        $this->repository->pushCriteria(
            criteria: new HasModulePermissionCriteria(
                module: $request->get('module'),
                permissionType: $request->get('permission_type'),
                roleLevel: $request->get('role_level')
            )
        );

        return parent::index($request);
    }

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

    public function store(UserStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create(
            $request->validated()
        );

        return $this->response->success(
            $this->transformer->transformOne($model)->toArray()
        );
    }

    public function update(int $id, UserUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

        return $this->response->success(
            $this->transformer->transformOne($model)->toArray()
        );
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
