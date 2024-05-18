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

namespace App\Core\Brand\Http\Controllers\API\V3\Admin;

use App\Core\Attachment\Repositories\AttachmentRepository;
use App\Core\Brand\DTOs\BrandUpdateOrCreateDTO;
use App\Core\Brand\Http\Requests\V3\Admin\BrandStoreRequest;
use App\Core\Brand\Http\Requests\V3\Admin\BrandUpdateRequest;
use App\Core\Brand\Http\Transformers\V3\Admin\BrandTransformer;
use App\Core\Brand\Repositories\BrandContactInfoRepository;
use App\Core\Brand\Repositories\BrandRepository;
use App\Core\Brand\Services\BrandService;
use App\Core\General\Contracts\Exceptions\BusinessException;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\BaseAdminAPIController;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class BrandController extends BaseAdminAPIController
{
    public function __construct(
        private BrandRepository            $brandRepository,
        private BrandTransformer           $brandTransformer,
        private BrandContactInfoRepository $contactInfoRepo,
        private AttachmentRepository       $attachmentRepository,
    )
    {
        parent::__construct($this->brandRepository, $this->brandTransformer);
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

    public function store(BrandStoreRequest $request): JsonResponse
    {
        $brandServiceDto = BrandUpdateOrCreateDTO::fromRequest($request);

        try {
            DB::beginTransaction();

            $brandService = new BrandService($brandServiceDto, $this->brandRepository, $this->contactInfoRepo, $this->attachmentRepository);
            $brandService->setUserId(UserService::userId());
            $model = $brandService->save();

            DB::commit();
        } catch (BusinessException $businessException) {
            DB::rollBack();

            return $this->response->unprocessableEntity($businessException->getMessage());
        }

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $brandId, BrandUpdateRequest $request): JsonResponse
    {
        $brand = $this->brandRepository->find($brandId);

        $brandServiceDto = BrandUpdateOrCreateDTO::fromRequest($request);
        $brandServiceDto->setBrandId($brand->id);

        try {
            DB::beginTransaction();

            $brandService = new BrandService($brandServiceDto, $this->brandRepository, $this->contactInfoRepo, $this->attachmentRepository);
            $brandService->setUserId(UserService::userId());
            $model = $brandService->save();

            DB::commit();
        } catch (BusinessException $businessException) {
            DB::rollBack();

            return $this->response->unprocessableEntity($businessException->getMessage());
        }

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $brandId): JsonResponse
    {
        $this->repository->delete($brandId);

        return $this->response->success();
    }

    public function toggleMain(int $brandId): JsonResponse
    {
        $brand = $this->repository->find($brandId);

        try {

            $brand->update([
                'is_main' => !$brand->is_main,
            ]);

            if ($brand->is_main) {
                $this->repository
                    ->newQuery()
                    ->where('id', $brand->id, '!=')
                    ->updateAll([
                        'is_main' => 0,
                    ]);
            }
        } catch (Exception $e) {
            return $this->response->unprocessableEntity($e->getMessage());
        }

        return $this->response->setMessage("اطلاعات با موفقیت ذخیره شد")->success();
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
