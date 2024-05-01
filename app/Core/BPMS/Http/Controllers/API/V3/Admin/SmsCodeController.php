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

namespace App\Core\BPMS\Http\Controllers\API\V3\Admin;

use App\Core\BPMS\Http\Requests\V3\Admin\SmsCodeStoreRequest;
use App\Core\BPMS\Http\Requests\V3\Admin\SmsCodeUpdateRequest;
use App\Core\BPMS\Http\Transformers\V3\Admin\SmsCodeTransformer;
use App\Core\BPMS\Repositories\SmsCodeRepository;
use App\Http\Controllers\BaseAdminAPIController;
use Illuminate\Http\JsonResponse;

class SmsCodeController extends BaseAdminAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(SmsCodeRepository::class), resolve(SmsCodeTransformer::class));
    }

    public function store(SmsCodeStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create(array_merge(['entity_type'=>'lms_products'], $request->validated()));

        return $this->response->setMessage('اطلاعات با موفقیت ذخیره شد')
            ->success($this->transformer->transformOne($model)->toArray())
        ;
    }

    public function update(int $id, SmsCodeUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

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
