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

namespace App\Core\Notify\Http\Controllers\API\V3\Admin;

use App\Core\Notify\Http\Requests\V3\Admin\SmsCodeStoreRequest;
use App\Core\Notify\Http\Requests\V3\Admin\SmsCodeUpdateRequest;
use App\Core\Notify\Http\Transformers\V3\Admin\SmsCodeTransformer;
use App\Core\Notify\Repositories\SmsCodeConfigRepository;
use App\Http\Controllers\BaseAdminAPIController;
use Illuminate\Http\JsonResponse;

class SmsCodeConfigController extends BaseAdminAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(SmsCodeConfigRepository::class), resolve(SmsCodeTransformer::class));
    }

    public function store(SmsCodeStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create(
            array_merge(
                $request->validated(),
                [
                    'user_registration' => (bool) $request->get('user_registration'),
                ]
            )
        );

        return $this->response->setMessage('اطلاعات با موفقیت ذخیره شد')
            ->success($this->transformer->transformOne($model)->toArray())
        ;
    }

    public function update(int $id, SmsCodeUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update(
            array_merge(
                $request->validated(),
                [
                    'user_registration' => (bool) $request->get('user_registration'),
                ]
            ),
            $id
        );

        return $this->response->setMessage('اطلاعات با موفقیت ذخیره شد')
            ->success($this->transformer->transformOne($model)->toArray())
        ;
    }

    public function delete(int $id): JsonResponse
    {
        $this->repository->delete($id);

        return $this->response->setMessage('کد با موفقیت حذف شد')->success();
    }
}
