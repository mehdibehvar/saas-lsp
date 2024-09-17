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

use App\Core\General\Contracts\Exceptions\BusinessException;
use App\Core\Term\Repositories\TermRepository;
use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\Portfolio\Http\Requests\V3\Admin\PortfolioStoreRequest;
use App\Modules\Portfolio\Http\Requests\V3\Admin\PortfolioUpdateRequest;
use App\Modules\Portfolio\Http\Transformers\V3\Admin\PortfolioTransformer;
use App\Modules\Portfolio\Repositories\PortfolioRepository;
use App\Modules\Portfolio\Services\PortfolioService;
use Illuminate\Http\JsonResponse;

class PortfolioController extends BaseAdminAPIController
{
    public function __construct(
        private readonly PortfolioRepository   $portfolioRepository,
        private readonly PortfolioTransformer  $portfolioTransformer,
        private readonly TermRepository        $termRepository
    )
    {
        parent::__construct($this->portfolioRepository, $this->portfolioTransformer);
    }


    public function store(PortfolioStoreRequest $request): JsonResponse
    {

        try {
            $portfolioService = new PortfolioService(
                $request,
                $this->portfolioRepository,
                $this->termRepository
            );
            $model = $portfolioService->save();
        } catch (BusinessException $businessException) {
            return $this->response->unprocessableEntity($businessException->getMessage());
        }

        return $this->response->success($this->transformer->transformOne($model)->toArray(), 'پروژه با موفقیت ایجاد شد');
    }

    public function update(int $portfolioId, PortfolioUpdateRequest $request): JsonResponse
    {

        try {
            $portfolioService = new PortfolioService(
                $request,
                $this->portfolioRepository,
                $this->termRepository
            );
            $model = $portfolioService->save();
        } catch (BusinessException $businessException) {
            return $this->response->unprocessableEntity($businessException->getMessage());
        }

        return $this->response->success($this->transformer->transformOne($model)->toArray(), 'تغییرات ذخیره شد');
    }

    public function delete(int $portfolioId): JsonResponse
    {
        $this->repository->delete($portfolioId);

        return $this->response->success();
    }
}
