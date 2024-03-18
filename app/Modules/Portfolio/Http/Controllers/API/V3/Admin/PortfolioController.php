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

namespace App\Modules\Portfolio\Http\Controllers\API\V3\Admin;

use App\Core\Attachment\Http\Transformers\V3\Admin\AttachmentTransformer;
use App\Core\Attachment\Repositories\AttachmentRepository;
use App\Core\General\Contracts\Exceptions\BusinessException;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Term\Repositories\TermRepository;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\Portfolio\DTOs\PortfolioUpdateOrCreateDTO;
use App\Modules\Portfolio\Http\Requests\V3\Admin\PortfolioGalleryStoreRequest;
use App\Modules\Portfolio\Http\Requests\V3\Admin\PortfolioStoreRequest;
use App\Modules\Portfolio\Http\Requests\V3\Admin\PortfolioUpdateRequest;
use App\Modules\Portfolio\Http\Transformers\V3\Admin\PortfolioTransformer;
use App\Modules\Portfolio\Repositories\PortfolioRepository;
use App\Modules\Portfolio\Services\PortfolioService;
use Illuminate\Http\JsonResponse;

class PortfolioController extends BaseAdminAPIController
{
    public function __construct(
        private PortfolioRepository $portfolioRepository,
        private PortfolioTransformer $portfolioTransformer,
        private TermRepository $termRepository,
        private AttachmentRepository $attachmentRepository,
        private AttachmentTransformer $attachmentTransf,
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
        $portfolioServiceDTO = PortfolioUpdateOrCreateDTO::fromRequest($request);

        try {
            $portfolioService = new PortfolioService($portfolioServiceDTO, $this->portfolioRepository, $this->termRepository, $this->attachmentRepository);
            $portfolioService->setUserId(UserService::userId());
            $model = $portfolioService->save();
        } catch (BusinessException $businessException) {
            return $this->response->unprocessableEntity($businessException->getMessage());
        }

        return $this->response->setMessage('پروژه با موفقیت ایجاد شد')->successfullyCreated($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $portfolioId, PortfolioUpdateRequest $request): JsonResponse
    {
        $portfolioServiceDTO = PortfolioUpdateOrCreateDTO::fromRequest($request);
        $portfolioServiceDTO->setPortfolioId($portfolioId);

        try {
            $portfolioService = new PortfolioService($portfolioServiceDTO, $this->portfolioRepository, $this->termRepository, $this->attachmentRepository);
            $portfolioService->setUserId(UserService::userId());
            $model = $portfolioService->save();
        } catch (BusinessException $businessException) {
            return $this->response->unprocessableEntity($businessException->getMessage());
        }

        return $this->response->setMessage('تغییرات ذخیره شد')->success($this->transformer->transformOne($model)->toArray());
    }

    public function gallery(int $portfolioId, PortfolioGalleryStoreRequest $request)
    {
        $portfolioServiceDTO = PortfolioUpdateOrCreateDTO::fromRequestGallery($request);
        $portfolioServiceDTO->setPortfolioId($portfolioId);

        try {
            $portfolioService = new PortfolioService($portfolioServiceDTO, $this->portfolioRepository, $this->termRepository, $this->attachmentRepository);
            $portfolioService->setUserId(UserService::userId());
            $portfolioService->saveGallery();
        } catch (BusinessException $businessException) {
            return $this->response->unprocessableEntity($businessException->getMessage());
        }

        $galleries = $portfolioService->gallery();

        return $this->response->setMessage('اضافه شد')->successfullyCreated($this->attachmentTransf->transformMany($galleries)->toArray());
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
