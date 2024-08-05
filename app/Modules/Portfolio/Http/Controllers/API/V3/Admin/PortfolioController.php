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

namespace App\Modules\Portfolio\Http\Controllers\API\V3\Admin;

use App\Core\Attachment\Http\Transformers\V3\Admin\AttachmentTransformer;
use App\Core\Attachment\Repositories\AttachmentRepository;
use App\Core\Brand\Repositories\BrandRepository;
use App\Core\General\Contracts\Exceptions\BusinessException;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Term\Repositories\TermRepository;
use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\Portfolio\DTOs\PortfolioGalleryDTO;
use App\Modules\Portfolio\DTOs\PortfolioUpdateOrCreateDTO;
use App\Modules\Portfolio\Enums\PortfolioStatus;
use App\Modules\Portfolio\Http\Requests\V3\Admin\PortfolioGalleryStoreRequest;
use App\Modules\Portfolio\Http\Requests\V3\Admin\PortfolioStoreRequest;
use App\Modules\Portfolio\Http\Requests\V3\Admin\PortfolioUpdateRequest;
use App\Modules\Portfolio\Http\Transformers\V3\Admin\PortfolioTransformer;
use App\Modules\Portfolio\Repositories\PortfolioRepository;
use App\Modules\Portfolio\Services\PortfolioGalleryService;
use App\Modules\Portfolio\Services\PortfolioService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class PortfolioController extends BaseAdminAPIController
{
    public function __construct(
        private readonly PortfolioRepository   $portfolioRepository,
        private readonly PortfolioTransformer  $portfolioTransformer,
        private readonly TermRepository        $termRepository,
        private readonly AttachmentRepository  $attachmentRepository,
        private readonly AttachmentTransformer $attachmentTransformer,
        private readonly BrandRepository       $brandRepository,
    )
    {
        parent::__construct($this->portfolioRepository, $this->portfolioTransformer);
    }


    public function store(PortfolioStoreRequest $request): JsonResponse
    {

        //try {
            $portfolioService = new PortfolioService(
                $request,
                $this->portfolioRepository,
                $this->termRepository,
                $this->attachmentRepository,
                $this->brandRepository,
            );
            $model = $portfolioService->save();
       /* } catch (BusinessException $businessException) {
            return $this->response->unprocessableEntity($businessException->getMessage());
        }*/

        return $this->response->setMessage('پروژه با موفقیت ایجاد شد')->successfullyCreated($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $portfolioId, PortfolioUpdateRequest $request): JsonResponse
    {

        try {
            $portfolioService = new PortfolioService(
                $request,
                $this->portfolioRepository,
                $this->termRepository,
                $this->attachmentRepository,
                $this->brandRepository,
            );
            $model = $portfolioService->save();
        } catch (BusinessException $businessException) {
            return $this->response->unprocessableEntity($businessException->getMessage());
        }

        return $this->response->setMessage('تغییرات ذخیره شد')->success($this->transformer->transformOne($model)->toArray());
    }

    public function gallery(int $portfolioId, PortfolioGalleryStoreRequest $request): JsonResponse
    {
        $portfolioGalleryServiceDTO = new PortfolioGalleryDTO(
            portfolioId: $portfolioId,
            galleryFile: $request->get('gallery_file'),
            galleryFileTitle: $request->get('gallery_file_title'),
            galleryFileDisplay: 'true' === $request->get('gallery_file_display'),
        );

        try {
            $portfolioService = new PortfolioGalleryService(
                $portfolioGalleryServiceDTO,
                $this->portfolioRepository,
                $this->attachmentRepository,
            );
            $portfolioService->saveGallery();
        } catch (BusinessException $businessException) {
            return $this->response->unprocessableEntity($businessException->getMessage());
        }

        $galleries = $portfolioService->gallery();

        return $this->response->setMessage('اضافه شد')->successfullyCreated($this->attachmentTransformer->transformMany($galleries)->toArray());
    }

    public function delete(int $portfolioId): JsonResponse
    {
        $this->repository->delete($portfolioId);

        return $this->response->success();
    }
}
